<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('church_location_id')->constrained('church_locations')->restrictOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name', 150)->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('verification_status', 32)->default('verified')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('wilayah', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('church_location_id')->nullable()->constrained('church_locations')->restrictOnDelete();
            $table->foreignUuid('stasi_id')->nullable()->constrained('stasi')->restrictOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name', 150)->unique();
            $table->string('wilayah_type', 24)->index(); // main_church | stasi
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('verification_status', 32)->default('verified')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['wilayah_type', 'stasi_id'], 'idx_wilayah_type_stasi');
        });

        Schema::create('lingkungan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('wilayah_id')->constrained('wilayah')->restrictOnDelete();
            $table->unsignedSmallInteger('number')->unique(); // 1..86 sesuai tabel tertulis
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->text('area_description')->nullable();
            $table->string('verification_status', 32)->default('verified')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['wilayah_id', 'number'], 'idx_lingkungan_wilayah_number');
        });

        // PostgreSQL CHECK constraints untuk integritas relasi wilayah_type <-> stasi_id
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("
                ALTER TABLE wilayah
                ADD CONSTRAINT chk_wilayah_type_values
                CHECK (wilayah_type IN ('main_church', 'stasi'))
            ");
            DB::statement("
                ALTER TABLE wilayah
                ADD CONSTRAINT chk_wilayah_parent_relation
                CHECK (
                    (wilayah_type = 'main_church' AND stasi_id IS NULL AND church_location_id IS NOT NULL)
                    OR
                    (wilayah_type = 'stasi' AND stasi_id IS NOT NULL)
                )
            ");
            DB::statement('
                ALTER TABLE lingkungan
                ADD CONSTRAINT chk_lingkungan_number_positive
                CHECK (number >= 1)
            ');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lingkungan');
        Schema::dropIfExists('wilayah');
        Schema::dropIfExists('stasi');
    }
};
