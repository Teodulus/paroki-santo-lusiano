<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizational_units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 60)->unique();
            $table->string('name', 150);
            $table->string('unit_type', 40)->index(); // parish, stasi, wilayah, lingkungan, kategorial
            $table->uuid('parent_id')->nullable()->index();
            $table->uuid('ref_entity_id')->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // Self-referencing FK ditambahkan setelah tabel dibuat (aman lintas PostgreSQL & SQLite)
        Schema::table('organizational_units', function (Blueprint $table) {
            $table->foreign('parent_id')->references('id')->on('organizational_units')->nullOnDelete();
        });

        Schema::create('positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 60)->unique();
            $table->string('name', 150);
            $table->string('unit_level', 32)->index(); // wilayah | lingkungan | stasi | parish
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('appointment_terms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 40)->unique(); // 2027-2030
            $table->string('name', 120);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('person_id')->constrained('people')->restrictOnDelete();
            $table->foreignUuid('position_id')->constrained('positions')->restrictOnDelete();
            $table->foreignUuid('term_id')->constrained('appointment_terms')->restrictOnDelete();
            $table->foreignUuid('organizational_unit_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignUuid('wilayah_id')->nullable()->constrained('wilayah')->restrictOnDelete();
            $table->foreignUuid('lingkungan_id')->nullable()->constrained('lingkungan')->restrictOnDelete();
            $table->date('term_start');
            $table->date('term_end');
            $table->string('status', 24)->default('active')->index(); // active | inactive | ended
            $table->string('verification_status', 32)->default('verified')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['wilayah_id', 'term_id', 'status'], 'idx_appointments_wilayah_term');
            $table->index(['lingkungan_id', 'term_id', 'status'], 'idx_appointments_lingkungan_term');
            $table->unique(
                ['person_id', 'position_id', 'term_id', 'wilayah_id', 'lingkungan_id'],
                'uq_appointments_person_pos_term_unit'
            );
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('
                ALTER TABLE appointments
                ADD CONSTRAINT chk_appointments_term_dates
                CHECK (term_end >= term_start)
            ');
            DB::statement('
                ALTER TABLE appointments
                ADD CONSTRAINT chk_appointments_target_unit
                CHECK (
                    (wilayah_id IS NOT NULL AND lingkungan_id IS NULL)
                    OR
                    (wilayah_id IS NULL AND lingkungan_id IS NOT NULL)
                    OR
                    (organizational_unit_id IS NOT NULL)
                )
            ');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('appointment_terms');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('organizational_units');
    }
};
