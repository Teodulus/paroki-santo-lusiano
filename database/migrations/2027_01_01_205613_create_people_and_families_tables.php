<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 60)->unique();
            $table->string('full_name', 200)->index();
            $table->string('normalized_name', 200)->index();
            $table->string('title_prefix', 50)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender', 20)->nullable();
            $table->boolean('possible_duplicate')->default(false)->index();
            $table->string('duplicate_group_key', 120)->nullable()->index();
            $table->text('review_notes')->nullable();
            $table->string('verification_status', 32)->default('pending_confirmation')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('families', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('family_code', 60)->unique();
            $table->foreignUuid('lingkungan_id')->constrained('lingkungan')->restrictOnDelete();
            $table->text('current_address')->nullable();
            $table->string('verification_status', 32)->default('pending_confirmation')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('family_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_id')->constrained('families')->cascadeOnDelete();
            $table->foreignUuid('person_id')->constrained('people')->restrictOnDelete();
            $table->string('relation_type', 40); // head, spouse, child, parent, other
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(true)->index();
            $table->timestamps();

            $table->unique(['family_id', 'person_id', 'relation_type'], 'uq_family_member_relation');
        });

        Schema::create('person_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('person_id')->constrained('people')->cascadeOnDelete();
            $table->string('contact_type', 40); // phone, whatsapp, email
            $table->string('value', 255);
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_public')->default(false);
            $table->timestamps();

            $table->index(['person_id', 'contact_type'], 'idx_person_contacts_type');
        });

        Schema::create('person_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('person_id')->constrained('people')->cascadeOnDelete();
            $table->foreignUuid('lingkungan_id')->nullable()->constrained('lingkungan')->nullOnDelete();
            $table->text('address_text')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('person_addresses');
        Schema::dropIfExists('person_contacts');
        Schema::dropIfExists('family_members');
        Schema::dropIfExists('families');
        Schema::dropIfExists('people');
    }
};
