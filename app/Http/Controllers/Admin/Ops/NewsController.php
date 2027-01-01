<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless(
            $user && ($user->hasPermission('news.create') || $user->hasPermission('news.publish')),
            403,
            'Anda tidak memiliki izin mengakses daftar berita.'
        );

        $articles = DB::table('news as n')
            ->join('news_categories as c', 'c.id', '=', 'n.news_category_id')
            ->select('n.*', 'c.name as category_name')
            ->orderByDesc('n.created_at')
            ->paginate(20);

        $categories = DB::table('news_categories')->where('is_active', true)->get();

        return view('admin.ops.news.index', compact('articles', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'news_category_id' => ['required', 'uuid', 'exists:news_categories,id'],
            'title' => ['required', 'string', 'max:220'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'body' => ['required', 'string'],
        ]);

        $id = (string) Str::uuid();
        DB::table('news')->insert([
            'id' => $id,
            'news_category_id' => $data['news_category_id'],
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'status' => 'draft',
            'author_id' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('news.created', 'success', $request->user(), 'news', $id, null, ['title' => $data['title']], $request);

        return back()->with('success', 'Draf berita berhasil disimpan.');
    }

    public function submitReview(Request $request, string $id): RedirectResponse
    {
        DB::table('news')->where('id', $id)->update(['status' => 'review', 'updated_at' => now()]);
        $this->audit->record('news.submitted_review', 'success', $request->user(), 'news', $id, null, [], $request);

        return back()->with('success', 'Berita diajukan untuk ditinjau.');
    }

    public function publish(Request $request, string $id): RedirectResponse
    {
        // Separation of Duties (BR-017): wajib izin news.publish terpisah dari Komsos/Editor
        abort_unless($request->user()->hasPermission('news.publish'), 403, 'Anda tidak memiliki izin menerbitkan berita.');
        $article = DB::table('news')->where('id', $id)->first();
        abort_unless($article, 404);

        DB::transaction(function () use ($id, $request) {
            DB::table('news')->where('id', $id)->update([
                'status' => 'published',
                'approved_by' => $request->user()->id,
                'published_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('news_approvals')->insert([
                'id' => (string) Str::uuid(),
                'news_id' => $id,
                'reviewer_id' => $request->user()->id,
                'decision' => 'approved',
                'notes' => 'Disetujui untuk publikasi.',
                'decided_at' => now(),
            ]);
        });

        $this->audit->record('news.published', 'success', $request->user(), 'news', $id, null, ['title' => $article->title], $request);

        return back()->with('success', 'Berita telah disetujui dan dipublikasikan.');
    }
}
