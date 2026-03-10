<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_accounts', function (Blueprint $table) {
            $table->tinyInteger('is_foreign')->after('is_sms_send')->default('0')->comment('1=foreign, 0=local');
            $table->tinyInteger('division_id')->after('class_id')->nullable();
            $table->tinyInteger('country_id')->after('upazila_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_accounts', function (Blueprint $table) {
            $table->dropColumn('is_foreign');
            $table->dropColumn('division_id');
            $table->dropColumn('country_id');
        });
    }
};
