<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AppointmentTerm;
use App\Models\ChurchLocation;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Models\Position;
use App\Models\Stasi;
use App\Models\Wilayah;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataAndHierarchyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_territorial_counts_and_hierarchy_match_baseline(): void
    {
        $this->assertSame(11, ChurchLocation::count()); // 1 GU + 6 Stasi + 4 Kapel
        $this->assertSame(6, Stasi::count());
        $this->assertSame(22, Wilayah::count());
        $this->assertSame(10, Wilayah::where('wilayah_type', 'main_church')->count());
        $this->assertSame(12, Wilayah::where('wilayah_type', 'stasi')->count());
        $this->assertSame(86, Lingkungan::count());

        // Nomor 1..86 lengkap tanpa hilang/duplikat
        $numbers = Lingkungan::orderBy('number')->pluck('number')->all();
        $this->assertSame(range(1, 86), $numbers);

        // Setiap wilayah GU = 5 lingkungan
        foreach (Wilayah::where('wilayah_type', 'main_church')->get() as $w) {
            $this->assertSame(5, $w->lingkungan()->count(), "Wilayah GU {$w->name} harus punya 5 lingkungan");
            $this->assertNull($w->stasi_id);
        }

        // Setiap wilayah Stasi = 3 lingkungan & tiap Stasi punya 2 wilayah
        foreach (Stasi::all() as $s) {
            $this->assertSame(2, $s->wilayah()->count(), "Stasi {$s->name} harus punya 2 wilayah");
        }
        foreach (Wilayah::where('wilayah_type', 'stasi')->get() as $w) {
            $this->assertSame(3, $w->lingkungan()->count(), "Wilayah Stasi {$w->name} harus punya 3 lingkungan");
            $this->assertNotNull($w->stasi_id);
        }
    }

    public function test_appointments_positions_and_term_counts_are_exact(): void
    {
        $this->assertSame(10, Position::count());
        $this->assertSame(1, AppointmentTerm::where('code', '2027-2030')->count());
        $this->assertSame(540, Person::count());
        $this->assertSame(110, Appointment::whereNotNull('wilayah_id')->whereNull('lingkungan_id')->count());
        $this->assertSame(430, Appointment::whereNotNull('lingkungan_id')->whereNull('wilayah_id')->count());
        $this->assertSame(540, Appointment::count());
    }

    public function test_duplicate_names_are_preserved_and_flagged_without_auto_merge(): void
    {
        $sintaDewi = Person::where('normalized_name', 'sinta dewi')->get();
        $this->assertCount(5, $sintaDewi);
        $this->assertTrue($sintaDewi->every(fn (Person $p) => $p->possible_duplicate === true));

        // Ejaan mirip tidak diubah
        $this->assertSame(1, Person::where('full_name', 'Eko Prasetyo')->count());
        $this->assertSame(3, Person::where('full_name', 'Eko Prasetio')->count());
    }

    public function test_chapels_are_marked_pending_confirmation_with_null_address(): void
    {
        $chapels = ChurchLocation::where('code', 'like', 'LOC-KP-%')->get();
        $this->assertCount(4, $chapels);
        foreach ($chapels as $chapel) {
            $this->assertNull($chapel->address);
            $this->assertSame('pending_confirmation', $chapel->verification_status);
        }
    }

    public function test_seeders_are_idempotent_when_executed_twice(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(6, Stasi::count());
        $this->assertSame(22, Wilayah::count());
        $this->assertSame(86, Lingkungan::count());
        $this->assertSame(540, Person::count());
        $this->assertSame(540, Appointment::count());
    }

    public function test_lingkungan_number_must_be_unique(): void
    {
        $wilayah = Wilayah::firstOrFail();

        $this->expectException(QueryException::class);
        Lingkungan::create([
            'wilayah_id' => $wilayah->id,
            'number' => 1,
            'code' => 'LING-DUP-TEST',
            'name' => 'Duplicate Number Test',
        ]);
    }
}
