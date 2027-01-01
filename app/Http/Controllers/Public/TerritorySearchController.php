<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchLingkunganRequest;
use App\Models\Lingkungan;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class TerritorySearchController extends Controller
{
    public function index(SearchLingkunganRequest $request): View
    {
        $query = trim((string) $request->validated('q', ''));
        $results = collect();

        if ($query !== '') {
            $results = $this->findMatchingLingkungan($query);
        }

        return view('public.territory.search', compact('query', 'results'));
    }

    public function autocomplete(SearchLingkunganRequest $request): JsonResponse
    {
        $query = trim((string) $request->validated('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $items = $this->findMatchingLingkungan($query)
            ->take(10)
            ->map(fn (Lingkungan $l) => [
                'number' => $l->number,
                'name' => $l->name,
                'wilayah' => $l->wilayah?->name,
                'stasi' => $l->wilayah?->stasi?->name,
                'url' => route('territory.lingkungan.show', $l->number),
            ])
            ->values();

        return response()->json($items);
    }

    private function findMatchingLingkungan(string $query)
    {
        $like = '%'.$query.'%';

        return Lingkungan::with('wilayah.stasi')
            ->where('is_active', true)
            ->where(function ($q) use ($like, $query) {
                $q->where('name', 'like', $like)
                    ->orWhere('code', 'like', $like)
                    ->orWhere('area_description', 'like', $like)
                    ->orWhereHas('wilayah', function ($wq) use ($like) {
                        $wq->where('name', 'like', $like)
                            ->orWhereHas('stasi', fn ($sq) => $sq->where('name', 'like', $like));
                    });

                if (ctype_digit($query)) {
                    $q->orWhere('number', (int) $query);
                }
            })
            ->orderBy('number')
            ->get();
    }
}
