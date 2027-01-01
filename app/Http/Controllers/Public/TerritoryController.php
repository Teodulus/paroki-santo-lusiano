<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ChurchLocation;
use App\Models\Lingkungan;
use App\Models\Stasi;
use App\Models\Wilayah;
use Illuminate\View\View;

class TerritoryController extends Controller
{
    public function map(): View
    {
        $stasi = Stasi::with(['wilayah' => fn ($q) => $q->withCount('lingkungan')->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $mainWilayah = Wilayah::withCount('lingkungan')
            ->where('wilayah_type', 'main_church')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $chapels = ChurchLocation::where('code', 'like', 'LOC-KP-%')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return view('public.territory.map', compact('stasi', 'mainWilayah', 'chapels'));
    }

    public function stasiIndex(): View
    {
        $stasi = Stasi::with(['wilayah' => fn ($q) => $q->withCount('lingkungan')->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.territory.stasi-index', compact('stasi'));
    }

    public function stasiShow(string $code): View
    {
        $stasi = Stasi::with([
            'churchLocation',
            'wilayah' => fn ($q) => $q->with(['lingkungan' => fn ($lq) => $lq->orderBy('number')])->orderBy('sort_order'),
        ])
            ->where('code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.territory.stasi-show', compact('stasi'));
    }

    public function wilayahIndex(): View
    {
        $wilayah = Wilayah::with('stasi')
            ->withCount('lingkungan')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->paginate(24);

        return view('public.territory.wilayah-index', compact('wilayah'));
    }

    public function wilayahShow(string $code): View
    {
        // Privasi Tahap 3: nama pengurus belum ditampilkan publik sampai ada persetujuan resmi
        $wilayah = Wilayah::with([
            'stasi',
            'lingkungan' => fn ($q) => $q->orderBy('number'),
        ])
            ->where('code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.territory.wilayah-show', compact('wilayah'));
    }

    public function lingkunganIndex(): View
    {
        $lingkungan = Lingkungan::with('wilayah.stasi')
            ->where('is_active', true)
            ->orderBy('number')
            ->paginate(25);

        return view('public.territory.lingkungan-index', compact('lingkungan'));
    }

    public function lingkunganShow(int $number): View
    {
        // Privasi Tahap 3: tanpa data pribadi, nomor telepon pribadi, maupun nama keluarga
        $lingkungan = Lingkungan::with('wilayah.stasi')
            ->where('number', $number)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.territory.lingkungan-show', compact('lingkungan'));
    }
}
