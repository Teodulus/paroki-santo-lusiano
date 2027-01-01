<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Baseline struktur teritorial sesuai Master Instructions (tidak diubah/dikarang)
        $structure = [
            ['label' => 'Gereja Utama', 'count' => 1, 'note' => '10 Wilayah | 50 Lingkungan', 'color' => 'var(--psl-crimson)', 'icon' => 'bi-building'],
            ['label' => 'Stasi', 'count' => 6, 'note' => '12 Wilayah | 36 Lingkungan', 'color' => 'var(--psl-sapphire)', 'icon' => 'bi-geo-alt-fill'],
            ['label' => 'Wilayah', 'count' => 22, 'note' => '10 Gereja Utama + 12 Stasi', 'color' => 'var(--psl-olive)', 'icon' => 'bi-diagram-3-fill'],
            ['label' => 'Lingkungan', 'count' => 86, 'note' => 'DATA MENUNGGU KONFIRMASI daftar nama', 'color' => 'var(--psl-amber)', 'icon' => 'bi-houses-fill'],
            ['label' => 'Kapel', 'count' => 4, 'note' => 'DATA MENUNGGU KONFIRMASI', 'color' => 'var(--psl-violet)', 'icon' => 'bi-star-fill'],
        ];

        $wilayahGerejaUtama = [
            'St. Lusiano',
            'St. Paulus',
            'St. Tomas Aquinas',
            'St. Mikael',
            'St. Yohanes Pembaptis',
            'St. Maria Bunda Allah',
            'St. Fransiskus Asisi',
            'St. Agustinus',
            'St. Theresia dari Kalkuta',
            'St. Ignatius Loyola',
        ];

        $stasi = [
            ['name' => 'Stasi St. Margaretha', 'wilayah' => ['St. Margaretha', 'St. Agatha']],
            ['name' => 'Stasi St. Joseph', 'wilayah' => ['St. Joseph', 'St. Stefanus Martir']],
            ['name' => 'Stasi St. Anastasia', 'wilayah' => ['St. Anastasia', 'St. Katarina Laboure']],
            ['name' => 'Stasi Hanna Simeon', 'wilayah' => ['St. Simeon', 'St. Hanna']],
            ['name' => 'Stasi St. Petersburg', 'wilayah' => ['St. Petrus Claver', 'St. Sirilus & Metodius']],
            ['name' => 'Stasi St. Paskalis', 'wilayah' => ['St. Paskalis', 'St. Karolus Borromeus']],
        ];

        return view('home', compact('structure', 'wilayahGerejaUtama', 'stasi'));
    }
}
