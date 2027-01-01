<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Services\DocumentStorageService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SacramentController extends Controller
{
    public const STATUSES = [
        'draft', 'submitted', 'under_review', 'need_revision',
        'approved', 'rejected', 'scheduled', 'completed', 'cancelled',
    ];

    public function __construct(
        private readonly AuditLogService $audit,
        private readonly DocumentStorageService $storage,
        private readonly NotificationService $notifications,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = (string) $request->query('status', '');

        $query = DB::table('sacrament_applications as a')
            ->join('sacrament_types as t', 't.id', '=', 'a.sacrament_type_id')
            ->select('a.*', 't.name as type_name')
            ->when($status !== '', fn ($q) => $q->where('a.status', $status))
            ->orderByDesc('a.created_at');

        // Umat biasa hanya melihat pengajuan miliknya sendiri
        if (! $user->hasPermission('sacrament.view')) {
            $query->where('a.applicant_user_id', $user->id);
        }

        $applications = $query->paginate(20)->withQueryString();
        $types = DB::table('sacrament_types')->where('is_active', true)->orderBy('name')->get();

        return view('admin.ops.sacraments.index', compact('applications', 'types', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sacrament_type_id' => ['required', 'uuid', 'exists:sacrament_types,id'],
            'applicant_name' => ['required', 'string', 'max:200'],
            'lingkungan_id' => ['nullable', 'uuid', 'exists:lingkungan,id'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $id = (string) Str::uuid();
        $number = 'SAK-'.now()->format('Ym').'-'.strtoupper(Str::random(5));

        DB::transaction(function () use ($id, $number, $data, $request) {
            DB::table('sacrament_applications')->insert([
                'id' => $id,
                'application_number' => $number,
                'sacrament_type_id' => $data['sacrament_type_id'],
                'applicant_user_id' => $request->user()->id,
                'lingkungan_id' => $data['lingkungan_id'] ?? null,
                'applicant_name' => $data['applicant_name'],
                'submitted_at' => now()->toDateString(),
                'status' => 'submitted',
                'admin_notes' => $data['admin_notes'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('sacrament_application_status_history')->insert([
                'id' => (string) Str::uuid(),
                'sacrament_application_id' => $id,
                'from_status' => 'draft',
                'to_status' => 'submitted',
                'changed_by' => $request->user()->id,
                'notes' => 'Pengajuan baru dikirim.',
                'created_at' => now(),
            ]);
        });

        $this->audit->record('sacrament.application.created', 'success', $request->user(), 'sacrament_application', $id, null, ['application_number' => $number], $request);
        $this->notifications->send($request->user()->id, 'sacrament', 'Pengajuan Sakramen Diterima', "Nomor pengajuan {$number} telah dicatat.", route('admin.ops.sacraments.show', $id));

        return redirect()->route('admin.ops.sacraments.show', $id)->with('success', "Pengajuan {$number} berhasil disimpan.");
    }

    public function show(Request $request, string $id): View
    {
        $application = DB::table('sacrament_applications as a')
            ->join('sacrament_types as t', 't.id', '=', 'a.sacrament_type_id')
            ->select('a.*', 't.name as type_name')
            ->where('a.id', $id)
            ->first();
        abort_unless($application, 404);

        $this->authorizeApplicationAccess($request, $application);

        $history = DB::table('sacrament_application_status_history')->where('sacrament_application_id', $id)->orderByDesc('created_at')->get();
        $documents = DB::table('sacrament_documents')->where('sacrament_application_id', $id)->orderByDesc('created_at')->get();

        return view('admin.ops.sacraments.show', compact('application', 'history', 'documents'));
    }

    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('sacrament.review'), 403);
        $application = DB::table('sacrament_applications')->where('id', $id)->first();
        abort_unless($application, 404);

        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
            'notes' => ['nullable', 'string', 'max:500'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === 'approved' && ! $request->user()->hasPermission('sacrament.approve')) {
            abort(403, 'Anda tidak memiliki izin menyetujui pengajuan sakramen.');
        }

        if ($data['status'] === 'rejected' && empty($data['rejection_reason'])) {
            return back()->withErrors(['rejection_reason' => 'Alasan penolakan wajib diisi.']);
        }

        DB::transaction(function () use ($id, $application, $data, $request) {
            DB::table('sacrament_applications')->where('id', $id)->update([
                'status' => $data['status'],
                'rejection_reason' => $data['status'] === 'rejected' ? $data['rejection_reason'] : $application->rejection_reason,
                'updated_at' => now(),
            ]);

            DB::table('sacrament_application_status_history')->insert([
                'id' => (string) Str::uuid(),
                'sacrament_application_id' => $id,
                'from_status' => $application->status,
                'to_status' => $data['status'],
                'changed_by' => $request->user()->id,
                'notes' => $data['notes'] ?? ($data['rejection_reason'] ?? null),
                'created_at' => now(),
            ]);
        });

        $this->audit->record('sacrament.status.updated', 'success', $request->user(), 'sacrament_application', $id, $data['notes'] ?? null, ['from' => $application->status, 'to' => $data['status']], $request);

        if ($application->applicant_user_id) {
            $this->notifications->send(
                $application->applicant_user_id,
                'sacrament_status',
                'Status Pengajuan Sakramen Berubah',
                "Pengajuan {$application->application_number} kini berstatus {$data['status']}.",
                route('admin.ops.sacraments.show', $id)
            );
        }

        return back()->with('success', 'Status pengajuan diperbarui dan dicatat dalam histori.');
    }

    public function uploadDocument(Request $request, string $id): RedirectResponse
    {
        $application = DB::table('sacrament_applications')->where('id', $id)->first();
        abort_unless($application, 404);
        $this->authorizeApplicationAccess($request, $application);

        $request->validate([
            'document_type' => ['required', 'in:form,cover_letter,requirement,supporting,result'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $stored = $this->storage->storePrivate($request->file('file'), 'sacraments/'.$id);
        $docId = (string) Str::uuid();

        DB::table('sacrament_documents')->insert([
            'id' => $docId,
            'sacrament_application_id' => $id,
            'document_type' => $request->input('document_type'),
            'original_name' => $stored['original_name'],
            'storage_disk' => $stored['storage_disk'],
            'storage_bucket' => config('supabase.buckets.sacrament_documents', 'sacrament-documents'),
            'storage_path' => $stored['storage_path'],
            'mime_type' => $stored['mime_type'],
            'file_size' => $stored['file_size'],
            'uploaded_by' => $request->user()->id,
            'review_status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('sacrament.document.uploaded', 'success', $request->user(), 'sacrament_document', $docId, null, ['application_id' => $id], $request);

        return back()->with('success', 'Dokumen privat berhasil diunggah dengan aman.');
    }

    public function downloadDocument(Request $request, string $docId): StreamedResponse
    {
        $doc = DB::table('sacrament_documents')->where('id', $docId)->first();
        abort_unless($doc, 404);

        $application = DB::table('sacrament_applications')->where('id', $doc->sacrament_application_id)->first();
        abort_unless($application, 404);
        $this->authorizeApplicationAccess($request, $application);

        $this->audit->record('sacrament.document.downloaded', 'success', $request->user(), 'sacrament_document', $docId, null, ['application_id' => $application->id], $request);

        return $this->storage->downloadPrivate($doc->storage_disk, $doc->storage_path, $doc->original_name);
    }

    private function authorizeApplicationAccess(Request $request, object $application): void
    {
        $user = $request->user();
        if ($user->hasPermission('sacrament.view') || $user->hasPermission('sacrament.manage_documents')) {
            return;
        }
        if ((int) $application->applicant_user_id === (int) $user->id) {
            return;
        }

        $this->audit->record('authz.sacrament.denied', 'denied', $user, 'sacrament_application', $application->id, 'Akses dokumen/pengajuan sakramen milik pengguna lain ditolak.', [], $request);
        abort(403, 'Akses ditolak.');
    }
}
