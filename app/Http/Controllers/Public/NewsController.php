<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $articles = DB::table('news as n')
            ->join('news_categories as c', 'c.id', '=', 'n.news_category_id')
            ->select('n.id', 'n.title', 'n.slug', 'n.excerpt', 'n.published_at', 'c.name as category_name')
            ->where('n.status', 'published')
            ->orderByDesc('n.published_at')
            ->paginate(12);

        return view('public.news.index', compact('articles'));
    }

    public function show(string $slug): View
    {
        $article = DB::table('news as n')
            ->join('news_categories as c', 'c.id', '=', 'n.news_category_id')
            ->select('n.id', 'n.title', 'n.slug', 'n.excerpt', 'n.body', 'n.published_at', 'c.name as category_name')
            ->where('n.slug', $slug)
            ->where('n.status', 'published')
            ->first();

        abort_unless($article, 404, 'Berita belum tersedia atau belum disetujui untuk publikasi.');

        return view('public.news.show', compact('article'));
    }
}
