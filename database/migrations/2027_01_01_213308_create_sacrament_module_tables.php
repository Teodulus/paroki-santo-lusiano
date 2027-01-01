<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sacrament_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('verification_status', 32)->default('pending_confirmation');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('sacrament_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('application_number', 50)->unique();
            $table->foreignUuid('sacrament_type_id')->constrained('sacrament_types')->restrictOnDelete();
            $table->foreignId('applicant_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->foreignUuid('wilayah_id')->nullable()->constrained('wilayah')->nullOnDelete();
            $table->foreignUuid('lingkungan_id')->nullable()->constrained('lingkungan')->nullOnDelete();
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('applicant_name', 200);
            $table->date('submitted_at')->nullable();
            $table->string('status', 32)->default('draft')->index();
            // draft, submitted, under_review, need_revision, approved, rejected, scheduled, completed, cancelled
            $table->text('admin_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('sacrament_application_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('sacrament_application_id')->constrained('sacrament_applications')->cascadeOnDelete();
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('sacrament_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('sacrament_application_id')->constrained('sacrament_applications')->cascadeOnDelete();
            $table->string('document_type', 60); // form, cover_letter, requirement, supporting, result
            $table->string('original_name', 255);
            $table->string('storage_disk', 40)->default('local');
            $table->string('storage_bucket', 80)->default('sacrament-documents');
            $table->string('storage_path', 500);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('review_status', 32)->default('pending');
            $table->timestamps();
        });

        Schema::create('sacrament_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('sacrament_application_id')->constrained('sacrament_applications')->cascadeOnDelete();
            $table->foreignUuid('church_location_id')->nullable()->constrained('church_locations')->nullOnDelete();
            $table->date('scheduled_date');
            $table->time('scheduled_time')->nullable();
            $table->string('celebrant_name', 150)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('sacrament_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('sacrament_application_id')->unique()->constrained('sacrament_applications')->restrictOnDelete();
            $table->string('register_number', 80)->unique();
            $table->date('celebrated_at');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sacrament_records');
        Schema::dropIfExists('sacrament_schedules');
        Schema::dropIfExists('sacrament_documents');
        Schema::dropIfExists('sacrament_application_status_history');
        Schema::dropIfExists('sacrament_applications');
        Schema::dropIfExists('sacrament_types');
    }
};
