<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fondasi Tahap 1:
     * - Tambahan kolom status/verifikasi pada users
     * - 10 Role inti (roles)
     * - Permissions & role_permissions
     * - Permission Sets (komsos_editor, liturgy_coordinator)
     * - Scoped assignments (user_roles, user_permission_sets)
     * - Explicit allow/deny overrides (user_permission_overrides)
     * - Append-only Audit Logs (audit_logs)
     *
     * Catatan: Tabel domain paroki (stasi, wilayah, lingkungan, umat, sakramen,
     * keuangan, dll.) akan dirancang & dimigrasikan pada Tahap 2 setelah ERD disetujui.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status', 32)->default('pending_verification')->index();
            $table->boolean('is_verified')->default(false)->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name', 120);
            $table->string('default_scope_type', 40)->default('public');
            $table->text('description')->nullable();
            $table->boolean('is_system')->default(true);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 96)->unique();
            $table->string('name', 150);
            $table->string('module', 64)->index();
            $table->text('description')->nullable();
            $table->boolean('is_sensitive')->default(false);
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::create('permission_sets', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('permission_set_permissions', function (Blueprint $table) {
            $table->foreignId('permission_set_id')->constrained('permission_sets')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->primary(['permission_set_id', 'permission_id']);
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $table->string('scope_type', 40)->default('public');
            $table->string('scope_id', 64)->nullable();
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_active'], 'idx_user_roles_active');
            $table->index(['scope_type', 'scope_id'], 'idx_user_roles_scope');
        });

        Schema::create('user_permission_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('permission_set_id')->constrained('permission_sets')->restrictOnDelete();
            $table->string('scope_type', 40)->default('parish');
            $table->string('scope_id', 64)->nullable();
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_active'], 'idx_user_perm_sets_active');
            $table->index(['scope_type', 'scope_id'], 'idx_user_perm_sets_scope');
        });

        Schema::create('user_permission_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->string('effect', 10); // 'allow' atau 'deny'
            $table->string('scope_type', 40)->nullable();
            $table->string('scope_id', 64)->nullable();
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'effect', 'is_active'], 'idx_user_perm_override_lookup');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_email', 255)->nullable();
            $table->string('action', 100)->index();
            $table->string('entity_type', 100)->nullable();
            $table->string('entity_id', 64)->nullable();
            $table->string('result', 32)->default('success')->index(); // success, denied, failed
            $table->string('reason', 255)->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('user_permission_overrides');
        Schema::dropIfExists('user_permission_sets');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('permission_set_permissions');
        Schema::dropIfExists('permission_sets');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'is_verified', 'verified_at', 'last_login_at', 'last_login_ip']);
        });
    }
};
