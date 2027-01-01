<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('account_type', 40)->default('cash'); // cash | bank | special_fund
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('transaction_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('flow_type', 20); // income | expense
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('transaction_number', 60)->unique();
            $table->foreignUuid('financial_account_id')->constrained('financial_accounts')->restrictOnDelete();
            $table->foreignUuid('transaction_category_id')->constrained('transaction_categories')->restrictOnDelete();
            $table->string('flow_type', 20)->index(); // income | expense
            $table->decimal('amount', 15, 2);
            $table->date('transaction_date')->index();
            $table->text('description');
            $table->string('status', 32)->default('draft')->index(); // draft | submitted | posted | reversed
            $table->uuid('reversed_transaction_id')->nullable()->index();
            $table->text('reversal_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::table('financial_transactions', function (Blueprint $table) {
            $table->foreign('reversed_transaction_id')->references('id')->on('financial_transactions')->nullOnDelete();
        });

        Schema::create('financial_budgets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('transaction_category_id')->constrained('transaction_categories')->restrictOnDelete();
            $table->unsignedSmallInteger('fiscal_year');
            $table->decimal('planned_amount', 15, 2);
            $table->string('status', 32)->default('draft'); // draft | approved
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['transaction_category_id', 'fiscal_year'], 'uq_budget_cat_year');
        });

        Schema::create('budget_realizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('financial_budget_id')->constrained('financial_budgets')->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->decimal('realized_amount', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['financial_budget_id', 'month'], 'uq_budget_real_month');
        });

        Schema::create('financial_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('financial_transaction_id')->constrained('financial_transactions')->cascadeOnDelete();
            $table->string('original_name', 255);
            $table->string('storage_disk', 40)->default('local');
            $table->string('storage_bucket', 80)->default('finance-proofs');
            $table->string('storage_path', 500);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('transaction_approvals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('financial_transaction_id')->constrained('financial_transactions')->cascadeOnDelete();
            $table->foreignId('approver_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 24); // approved | rejected | reversed
            $table->text('notes')->nullable();
            $table->timestamp('decided_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_approvals');
        Schema::dropIfExists('financial_documents');
        Schema::dropIfExists('budget_realizations');
        Schema::dropIfExists('financial_budgets');
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('transaction_categories');
        Schema::dropIfExists('financial_accounts');
    }
};
