<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('person_id')->nullable()->unique()->constrained('people')->nullOnDelete();
            $table->string('display_name', 150);
            $table->string('preferred_locale', 10)->default('id'); // id | en
            $table->string('phone_masked', 50)->nullable();
            $table->timestamps();
        });

        // Pendukung multi-scope opsional di atas user_roles Tahap 1
        Schema::create('role_scopes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_role_id')->constrained('user_roles')->cascadeOnDelete();
            $table->string('scope_type', 40); // system, parish, stasi, wilayah, lingkungan, organization, self, finance
            $table->string('scope_id', 64)->nullable(); // dapat menampung UUID entity
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['user_role_id', 'scope_type', 'scope_id'], 'uq_role_scopes_unique');
            $table->index(['scope_type', 'scope_id'], 'idx_role_scopes_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_scopes');
        Schema::dropIfExists('profiles');
    }
};
