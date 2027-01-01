<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('birth_place', 120)->nullable()->after('gender');
            $table->string('marital_status', 40)->nullable()->after('birth_place');
            $table->string('membership_status', 40)->default('active')->after('marital_status')->index();
            $table->date('joined_at')->nullable()->after('membership_status');
        });
    }

    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['birth_place', 'marital_status', 'membership_status', 'joined_at']);
        });
    }
};
