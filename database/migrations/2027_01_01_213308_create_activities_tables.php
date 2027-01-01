<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name', 120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('activity_category_id')->constrained('activity_categories')->restrictOnDelete();
            $table->foreignUuid('church_location_id')->nullable()->constrained('church_locations')->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('description')->nullable();
            $table->string('organizer_name', 150)->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->unsignedInteger('quota')->nullable();
            $table->string('status', 32)->default('draft')->index(); // draft | published | cancelled | archived
            $table->boolean('is_registration_open')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('activity_registrations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('participant_name', 200);
            $table->string('contact_email', 150)->nullable();
            $table->string('status', 32)->default('registered'); // registered | cancelled
            $table->timestamps();

            $table->unique(['activity_id', 'contact_email'], 'uq_activity_reg_email');
        });

        Schema::create('activity_attendances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('activity_registration_id')->unique()->constrained('activity_registrations')->cascadeOnDelete();
            $table->string('attendance_status', 32)->default('present'); // present | absent | excused
            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('activity_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('storage_path', 500);
            $table->string('classification', 32)->default('internal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_documents');
        Schema::dropIfExists('activity_attendances');
        Schema::dropIfExists('activity_registrations');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('activity_categories');
    }
};
