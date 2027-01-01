<?php

namespace Tests\Feature;

use App\Models\Lingkungan;
use App\Models\Stasi;
use App\Models\Wilayah;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_loads_with_seo_metadata_and_baseline_counts(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Paroki Santo Lusiano');
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('DATA JADWAL MENUNGGU KONFIRMASI');
        $response->assertSee('6');
        $response->assertSee('22');
        $response->assertSee('86');
    }

    public function test_all_primary_public_pages_return_ok(): void
    {
        $urls = [
            '/profil/sejarah',
            '/profil/santo-pelindung',
            '/profil/visi-misi',
            '/profil/arah-dasar-pastoral',
            '/profil/struktur-dpp',
            '/profil/dewan-keuangan',
            '/jadwal-misa',
            '/jadwal-misa/english-mass',
            '/jadwal-misa/imam',
            '/wilayah-paroki/peta',
            '/wilayah-paroki/stasi',
            '/wilayah-paroki/wilayah',
            '/wilayah-paroki/lingkungan',
            '/wilayah-paroki/cari-lingkungan',
            '/sakramen',
            '/sakramen/baptis',
            '/sakramen/komuni-pertama',
            '/sakramen/krisma',
            '/sakramen/katekumen',
            '/sakramen/perkawinan',
            '/sakramen/pengurapan-orang-sakit',
            '/sakramen/umat-pindahan',
            '/komunitas',
            '/komunitas/omk',
            '/komunitas/bia-bir',
            '/komunitas/wkri',
            '/berita',
            '/warta-paroki',
            '/persembahan',
            '/kontak',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_directory_detail_pages_work_and_do_not_leak_officer_names(): void
    {
        $stasi = Stasi::where('code', 'STASI-01')->firstOrFail();
        $wilayah = Wilayah::where('code', 'WIL-01')->firstOrFail();
        $lingkungan = Lingkungan::where('number', 1)->firstOrFail();

        $this->get(route('territory.stasi.show', $stasi->code))
            ->assertOk()
            ->assertSee($stasi->name);

        // Privasi: nama pengurus tidak boleh tampil di halaman publik sebelum disetujui
        $this->get(route('territory.wilayah.show', $wilayah->code))
            ->assertOk()
            ->assertSee($wilayah->name)
            ->assertDontSee('Hendrawan Kusuma');

        $this->get(route('territory.lingkungan.show', $lingkungan->number))
            ->assertOk()
            ->assertSee($lingkungan->name)
            ->assertDontSee('Bambang Sutrisno');
    }

    public function test_cari_lingkungan_search_and_unmapped_message(): void
    {
        // Hasil ditemukan
        $this->get('/wilayah-paroki/cari-lingkungan?q=Petrus')
            ->assertOk()
            ->assertSee('St. Petrus Rasul');

        // JSON autocomplete
        $this->getJson('/wilayah-paroki/api/cari-lingkungan?q=Petrus')
            ->assertOk()
            ->assertJsonFragment(['name' => 'St. Petrus Rasul']);

        // Alamat/cluster belum dipetakan
        $this->get('/wilayah-paroki/cari-lingkungan?q=ClusterFiktif999')
            ->assertOk()
            ->assertSee('Data pemetaan alamat belum tersedia. Silakan hubungi sekretariat paroki untuk mendapatkan informasi.');
    }

    public function test_english_mass_page_shows_verification_disclaimer(): void
    {
        $this->get('/jadwal-misa/english-mass')
            ->assertOk()
            ->assertSee('DATA MENUNGGU KONFIRMASI')
            ->assertSee('17.00 WIB')
            ->assertSee('18.00 WIB')
            ->assertSee('JtA');
    }

    public function test_sitemap_xml_is_valid_and_excludes_admin_routes(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $response->assertSee('<urlset', false);
        $response->assertSee('/wilayah-paroki/stasi/STASI-01', false);
        $response->assertDontSee('/dashboard', false);
    }

    public function test_unknown_profile_or_news_slug_returns_404(): void
    {
        $this->get('/profil/tidak-ada')->assertNotFound();
        $this->get('/berita/belum-terbit')->assertNotFound();
    }
}
