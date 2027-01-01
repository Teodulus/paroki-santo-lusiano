<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mass_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name', 120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('mass_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('church_location_id')->constrained('church_locations')->restrictOnDelete();
            $table->foreignUuid('mass_type_id')->constrained('mass_types')->restrictOnDelete();
            $table->date('schedule_date');
            $table->string('day_name', 20);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('language', 20)->default('id'); // id | en
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_pattern', 80)->nullable();
            $table->string('celebrant_name', 150)->nullable();
            $table->string('status', 32)->default('draft')->index(); // draft | verified | published | cancelled
            $table->text('notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['church_location_id', 'schedule_date', 'start_time'], 'idx_mass_loc_date_time');
        });

        Schema::create('priest_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('mass_schedule_id')->constrained('mass_schedules')->cascadeOnDelete();
            $table->string('priest_name', 150);
            $table->string('status', 32)->default('pending'); // pending | confirmed | cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('liturgy_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('mass_schedule_id')->constrained('mass_schedules')->cascadeOnDelete();
            $table->foreignUuid('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('officer_name', 150);
            $table->string('role_name', 80); // lektor, pemazmur, koor, tatib, prodiakon, misdinar
            $table->string('status', 32)->default('scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liturgy_assignments');
        Schema::dropIfExists('priest_assignments');
        Schema::dropIfExists('mass_schedules');
        Schema::dropIfExists('mass_types');
    }
};
