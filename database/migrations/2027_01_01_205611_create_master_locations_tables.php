<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('location_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 40)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('church_locations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('location_type_id')->constrained('location_types')->restrictOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->text('address')->nullable();
            $table->text('description')->nullable();
            $table->string('verification_status', 32)->default('pending_confirmation')->index();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('location_coordinates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('church_location_id')->constrained('church_locations')->cascadeOnDelete();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('map_url')->nullable();
            $table->string('source', 100)->nullable();
            $table->string('verification_status', 32)->default('pending_confirmation')->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique('church_location_id', 'uq_location_coordinates_location');
        });

        Schema::create('location_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('church_location_id')->constrained('church_locations')->cascadeOnDelete();
            $table->string('contact_type', 40); // phone, whatsapp, email, secretariat_hours
            $table->string('label', 100)->nullable();
            $table->string('value', 255);
            $table->boolean('is_public')->default(false)->index();
            $table->string('verification_status', 32)->default('pending_confirmation')->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['church_location_id', 'contact_type'], 'idx_loc_contacts_type');
        });

        Schema::create('location_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('church_location_id')->constrained('church_locations')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('document_type', 50); // map, decree, guideline, photo
            $table->string('storage_bucket', 80)->default('internal-archives');
            $table->string('storage_path', 500);
            $table->string('classification', 32)->default('internal')->index(); // public, internal, confidential
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('location_documents');
        Schema::dropIfExists('location_contacts');
        Schema::dropIfExists('location_coordinates');
        Schema::dropIfExists('church_locations');
        Schema::dropIfExists('location_types');
    }
};
