<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function index(): View
    {
        $accounts = DB::table('financial_accounts')->orderBy('code')->get();
        $categories = DB::table('transaction_categories')->orderBy('flow_type')->orderBy('name')->get();
        $transactions = DB::table('financial_transactions as t')
            ->join('financial_accounts as a', 'a.id', '=', 't.financial_account_id')
            ->join('transaction_categories as c', 'c.id', '=', 't.transaction_category_id')
            ->select('t.*', 'a.name as account_name', 'c.name as category_name')
            ->orderByDesc('t.transaction_date')
            ->orderByDesc('t.created_at')
            ->paginate(20);

        $totals = [
            'income' => (float) DB::table('financial_transactions')->where('status', 'posted')->where('flow_type', 'income')->sum('amount'),
            'expense' => (float) DB::table('financial_transactions')->where('status', 'posted')->where('flow_type', 'expense')->sum('amount'),
        ];

        return view('admin.ops.finance.index', compact('accounts', 'categories', 'transactions', 'totals'));
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:financial_accounts,code'],
            'name' => ['required', 'string', 'max:150'],
            'account_type' => ['required', 'in:cash,bank,special_fund'],
        ]);

        $id = (string) Str::uuid();
        DB::table('financial_accounts')->insert([
            'id' => $id,
            ...$data,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('finance.account.created', 'success', $request->user(), 'financial_account', $id, null, $data, $request);

        return back()->with('success', 'Akun kas berhasil dibuat.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:transaction_categories,code'],
            'name' => ['required', 'string', 'max:150'],
            'flow_type' => ['required', 'in:income,expense'],
        ]);

        $id = (string) Str::uuid();
        DB::table('transaction_categories')->insert([
            'id' => $id,
            ...$data,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('finance.category.created', 'success', $request->user(), 'transaction_category', $id, null, $data, $request);

        return back()->with('success', 'Kategori transaksi berhasil ditambahkan.');
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'financial_account_id' => ['required', 'uuid', 'exists:financial_accounts,id'],
            'transaction_category_id' => ['required', 'uuid', 'exists:transaction_categories,id'],
            'flow_type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $id = (string) Str::uuid();
        $number = 'TRX-'.now()->format('Ym').'-'.strtoupper(Str::random(6));

        DB::table('financial_transactions')->insert([
            'id' => $id,
            'transaction_number' => $number,
            ...$data,
            'status' => 'submitted',
            'created_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('finance.transaction.created', 'success', $request->user(), 'financial_transaction', $id, null, ['number' => $number, 'flow_type' => $data['flow_type']], $request);

        return back()->with('success', "Transaksi {$number} diajukan untuk persetujuan.");
    }

    public function approve(Request $request, string $id): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('finance.approve'), 403);
        $tx = DB::table('financial_transactions')->where('id', $id)->first();
        abort_unless($tx, 404);
        abort_if($tx->status === 'posted', 422, 'Transaksi sudah diposting.');

        DB::transaction(function () use ($id, $request) {
            DB::table('financial_transactions')->where('id', $id)->update([
                'status' => 'posted',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('transaction_approvals')->insert([
                'id' => (string) Str::uuid(),
                'financial_transaction_id' => $id,
                'approver_id' => $request->user()->id,
                'decision' => 'approved',
                'notes' => 'Disetujui dan diposting.',
                'decided_at' => now(),
            ]);
        });

        $this->audit->record('finance.transaction.approved', 'success', $request->user(), 'financial_transaction', $id, null, ['number' => $tx->transaction_number], $request);

        return back()->with('success', "Transaksi {$tx->transaction_number} disetujui dan diposting.");
    }

    public function reverse(Request $request, string $id): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('finance.approve'), 403);
        $tx = DB::table('financial_transactions')->where('id', $id)->first();
        abort_unless($tx && $tx->status === 'posted', 422, 'Hanya transaksi berstatus posted yang dapat di-reversal.');

        $data = $request->validate([
            'reversal_reason' => ['required', 'string', 'max:500'],
        ]);

        $reversalId = (string) Str::uuid();
        $reversalNumber = 'REV-'.now()->format('Ym').'-'.strtoupper(Str::random(6));
        $oppositeFlow = $tx->flow_type === 'income' ? 'expense' : 'income';

        DB::transaction(function () use ($tx, $id, $reversalId, $reversalNumber, $oppositeFlow, $data, $request) {
            DB::table('financial_transactions')->where('id', $id)->update([
                'status' => 'reversed',
                'reversal_reason' => $data['reversal_reason'],
                'updated_at' => now(),
            ]);

            DB::table('financial_transactions')->insert([
                'id' => $reversalId,
                'transaction_number' => $reversalNumber,
                'financial_account_id' => $tx->financial_account_id,
                'transaction_category_id' => $tx->transaction_category_id,
                'flow_type' => $oppositeFlow,
                'amount' => $tx->amount,
                'transaction_date' => now()->toDateString(),
                'description' => "REVERSAL dari {$tx->transaction_number}: {$data['reversal_reason']}",
                'status' => 'posted',
                'reversed_transaction_id' => $id,
                'reversal_reason' => $data['reversal_reason'],
                'created_by' => $request->user()->id,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('transaction_approvals')->insert([
                'id' => (string) Str::uuid(),
                'financial_transaction_id' => $id,
                'approver_id' => $request->user()->id,
                'decision' => 'reversed',
                'notes' => $data['reversal_reason'],
                'decided_at' => now(),
            ]);
        });

        $this->audit->record('finance.transaction.reversed', 'success', $request->user(), 'financial_transaction', $id, $data['reversal_reason'], ['reversal_number' => $reversalNumber], $request);

        return back()->with('success', "Transaksi {$tx->transaction_number} telah di-reversal melalui {$reversalNumber}. Histori tetap terjaga.");
    }
}
