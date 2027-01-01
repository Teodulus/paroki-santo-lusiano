<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function index(): View
    {
        $organizations = DB::table('organizations')
            ->select('*')
            ->selectSub(fn ($q) => $q->from('organization_members')->whereColumn('organization_id', 'organizations.id')->where('status', 'active')->selectRaw('count(*)'), 'members_count')
            ->orderBy('name')
            ->get();

        return view('admin.ops.organizations.index', compact('organizations'));
    }

    public function show(string $id): View
    {
        $org = DB::table('organizations')->where('id', $id)->first();
        abort_unless($org, 404);

        $members = DB::table('organization_members')->where('organization_id', $id)->orderBy('member_name')->get();

        return view('admin.ops.organizations.show', compact('org', 'members'));
    }

    public function addMember(Request $request, string $id): RedirectResponse
    {
        $org = DB::table('organizations')->where('id', $id)->first();
        abort_unless($org, 404);

        $data = $request->validate([
            'member_name' => ['required', 'string', 'max:200'],
            'joined_at' => ['nullable', 'date'],
        ]);

        $memberId = (string) Str::uuid();
        DB::table('organization_members')->insert([
            'id' => $memberId,
            'organization_id' => $id,
            'member_name' => $data['member_name'],
            'joined_at' => $data['joined_at'] ?? now()->toDateString(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('organization.member_added', 'success', $request->user(), 'organization_member', $memberId, null, ['organization_id' => $id], $request);

        return back()->with('success', 'Anggota organisasi berhasil ditambahkan.');
    }
}
