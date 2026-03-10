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
        Schema::create('help_desk_numbers', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('category')->comment('1=General,2=Madrasah,3=Technical,4=Primary')->nullable();
            $table->bigInteger('district_uid')->nullable();
            $table->string('mobile_no')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('help_desk_numbers');
    }
};
