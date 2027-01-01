<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('full_name', 200)->nullable();
            $table->text('description')->nullable();
            $table->string('verification_status', 32)->default('pending_confirmation');
            $table->boolean('is_public')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('organization_positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name', 120);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('organization_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignUuid('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('member_name', 200);
            $table->date('joined_at')->nullable();
            $table->string('status', 32)->default('active'); // active | inactive
            $table->timestamps();
        });

        Schema::create('organization_appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignUuid('organization_position_id')->constrained('organization_positions')->restrictOnDelete();
            $table->foreignUuid('organization_member_id')->constrained('organization_members')->cascadeOnDelete();
            $table->date('term_start');
            $table->date('term_end');
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_appointments');
        Schema::dropIfExists('organization_members');
        Schema::dropIfExists('organization_positions');
        Schema::dropIfExists('organizations');
    }
};
