<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Lingkungan;
use App\Models\Stasi;
use App\Models\Wilayah;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            route('home'),
            route('mass.index'),
            route('mass.english'),
            route('mass.priests'),
            route('territory.map'),
            route('territory.stasi.index'),
            route('territory.wilayah.index'),
            route('territory.lingkungan.index'),
            route('territory.search'),
            route('sacraments.index'),
            route('communities.index'),
            route('news.index'),
            route('warta.index'),
            route('offering.index'),
            route('contact.index'),
        ];

        foreach (Stasi::where('is_active', true)->pluck('code') as $code) {
            $urls[] = route('territory.stasi.show', $code);
        }

        foreach (Wilayah::where('is_active', true)->pluck('code') as $code) {
            $urls[] = route('territory.wilayah.show', $code);
        }

        foreach (Lingkungan::where('is_active', true)->pluck('number') as $num) {
            $urls[] = route('territory.lingkungan.show', $num);
        }

        $xml = view('public.sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
