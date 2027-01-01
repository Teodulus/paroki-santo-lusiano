<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Services\DocumentStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WartaController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit,
        private readonly DocumentStorageService $storage,
    ) {}

    public function index(): View
    {
        $editions = DB::table('warta_editions')->orderByDesc('publish_date')->paginate(20);

        return view('admin.ops.warta.index', compact('editions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'issue_number' => ['required', 'string', 'max:50', 'unique:warta_editions,issue_number'],
            'title' => ['required', 'string', 'max:200'],
            'publish_date' => ['required', 'date'],
            'summary' => ['nullable', 'string', 'max:500'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $stored = $this->storage->storePublicPdf($request->file('file'), 'warta');
        $id = (string) Str::uuid();

        DB::table('warta_editions')->insert([
            'id' => $id,
            'issue_number' => $data['issue_number'],
            'title' => $data['title'],
            'publish_date' => $data['publish_date'],
            'summary' => $data['summary'] ?? null,
            'storage_disk' => $stored['storage_disk'],
            'storage_path' => $stored['storage_path'],
            'mime_type' => $stored['mime_type'],
            'file_size' => $stored['file_size'],
            'status' => 'draft',
            'uploaded_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('warta.uploaded', 'success', $request->user(), 'warta_edition', $id, null, ['issue_number' => $data['issue_number']], $request);

        return back()->with('success', 'Edisi Warta Paroki berhasil diunggah sebagai draf.');
    }

    public function publish(Request $request, string $id): RedirectResponse
    {
        DB::table('warta_editions')->where('id', $id)->update([
            'status' => 'published',
            'approved_by' => $request->user()->id,
            'updated_at' => now(),
        ]);
        $this->audit->record('warta.published', 'success', $request->user(), 'warta_edition', $id, null, [], $request);

        return back()->with('success', 'Warta Paroki telah dipublikasikan.');
    }
}
