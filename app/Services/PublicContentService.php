<?php

namespace App\Services;

/**
 * Penyedia katalog konten publik terstruktur sebelum modul CMS, Jadwal, dan
 * Sakramen terhubung ke tabel database pada Tahap 4 & 5.
 *
 * Prinsip: tidak mengarang jadwal, sejarah, nama imam, alamat, telepon, atau QRIS.
 */
class PublicContentService
{
    public function profileSections(): array
    {
        return [
            'sejarah' => [
                'title' => 'Sejarah Paroki',
                'subtitle' => 'Rekam jejak berdirinya Paroki Santo Lusiano, Jatiluhur Selatan.',
                'badge' => 'Profil Paroki',
            ],
            'santo-pelindung' => [
                'title' => 'Santo Pelindung',
                'subtitle' => 'Riwayat dan teladan Santo Lusiano sebagai pelindung paroki.',
                'badge' => 'Profil Paroki',
            ],
            'visi-misi' => [
                'title' => 'Visi dan Misi',
                'subtitle' => 'Arah pelayanan pastoral dan persekutuan umat paroki.',
                'badge' => 'Profil Paroki',
            ],
            'arah-dasar-pastoral' => [
                'title' => 'Arah Dasar Pastoral',
                'subtitle' => 'Pedoman karya pastoral periode kepengurusan 2027–2030.',
                'badge' => 'Profil Paroki',
            ],
            'struktur-dpp' => [
                'title' => 'Struktur DPP',
                'subtitle' => 'Dewan Pastoral Paroki Santo Lusiano masa bakti 2027–2030.',
                'badge' => 'Kelembagaan',
            ],
            'dewan-keuangan' => [
                'title' => 'Dewan Keuangan Paroki',
                'subtitle' => 'Susunan dan mandat pengelolaan keuangan paroki (DKP).',
                'badge' => 'Kelembagaan',
            ],
        ];
    }

    public function sacraments(): array
    {
        return [
            'baptis' => [
                'title' => 'Sakramen Baptis',
                'icon' => 'bi-droplet-fill',
                'color' => 'var(--psl-sapphire)',
                'summary' => 'Panduan penerimaan Sakramen Baptis bayi, anak, dan dewasa.',
            ],
            'komuni-pertama' => [
                'title' => 'Komuni Pertama',
                'icon' => 'bi-brightness-high-fill',
                'color' => 'var(--psl-amber)',
                'summary' => 'Informasi pembinaan dan penerimaan Sakramen Ekaristi pertama kali.',
            ],
            'krisma' => [
                'title' => 'Sakramen Krisma',
                'icon' => 'bi-fire',
                'color' => 'var(--psl-crimson)',
                'summary' => 'Panduan persiapan dan penerimaan Sakramen Penguatan.',
            ],
            'katekumen' => [
                'title' => 'Katekumen',
                'icon' => 'bi-book-half',
                'color' => 'var(--psl-olive)',
                'summary' => 'Informasi kelas katekumenat bagi calon baptis dewasa.',
            ],
            'perkawinan' => [
                'title' => 'Sakramen Perkawinan',
                'icon' => 'bi-hearts',
                'color' => 'var(--psl-violet)',
                'summary' => 'Panduan KPP, penyelidikan kanonik, dan persiapan perkawinan Katolik.',
            ],
            'pengurapan-orang-sakit' => [
                'title' => 'Pengurapan Orang Sakit',
                'icon' => 'bi-bandaid-fill',
                'color' => 'var(--psl-crimson)',
                'summary' => 'Layanan kunjungan imam/prodiakon dan komuni orang sakit.',
            ],
            'umat-pindahan' => [
                'title' => 'Pelayanan Umat Berpindah',
                'icon' => 'bi-arrow-left-right',
                'color' => 'var(--psl-sapphire)',
                'summary' => 'Prosedur registrasi umat baru, pindah, dan domisili sementara.',
            ],
        ];
    }

    public function communities(): array
    {
        return [
            'omk' => ['name' => 'OMK', 'full_name' => 'Orang Muda Katolik', 'icon' => 'bi-lightning-charge-fill', 'color' => 'var(--psl-crimson)'],
            'bia-bir' => ['name' => 'BIA / BIR', 'full_name' => 'Bina Iman Anak & Remaja', 'icon' => 'bi-emoji-smile-fill', 'color' => 'var(--psl-gold)'],
            'wkri' => ['name' => 'WKRI', 'full_name' => 'Wanita Katolik Republik Indonesia', 'icon' => 'bi-flower1', 'color' => 'var(--psl-violet)'],
            'legio-maria' => ['name' => 'Legio Maria', 'full_name' => 'Legio Maria', 'icon' => 'bi-shield-fill', 'color' => 'var(--psl-sapphire)'],
            'pdkk' => ['name' => 'PDKK', 'full_name' => 'Persekutuan Doa Karismatik Katolik', 'icon' => 'bi-music-note-beamed', 'color' => 'var(--psl-amber)'],
            'kks' => ['name' => 'KKS', 'full_name' => 'Kerasulan Kitab Suci', 'icon' => 'bi-journal-bookmark-fill', 'color' => 'var(--psl-olive)'],
            'adiyuswa' => ['name' => 'Paguyuban Adiyuswa', 'full_name' => 'Komunitas Lanjut Usia Paroki', 'icon' => 'bi-heart-pulse-fill', 'color' => 'var(--psl-crimson)'],
            'lainnya' => ['name' => 'Kelompok Pelayanan Lainnya', 'full_name' => 'Lektor, Pemazmur, Koor, Misdinar, Prodiakon, PSE & HAAK', 'icon' => 'bi-people-fill', 'color' => 'var(--psl-sapphire)'],
        ];
    }

    public function englishMassBaseline(): array
    {
        return [
            'status' => 'DATA MENUNGGU KONFIRMASI',
            'notes' => [
                'Kebutuhan awal jadwal: Minggu pukul 17.00 WIB (wajib diverifikasi sebelum publikasi resmi).',
                'Kebutuhan awal jadwal: Jumat Pertama pukul 18.00 WIB (wajib diverifikasi sebelum publikasi resmi).',
                'Rencana kolaborasi dengan Parish John the Apostle (JtA) — menunggu konfirmasi resmi.',
                'Informasi imam selebran dan kontak komunitas masih menunggu verifikasi.',
            ],
        ];
    }
}
