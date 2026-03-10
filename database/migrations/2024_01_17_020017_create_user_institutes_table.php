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
        Schema::create('user_institutes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('caid')->unique();
            $table->integer('eiin')->nullable()->index();
            $table->string('name')->nullable();
            $table->string('phone_no', 20)->nullable();
            $table->string('email', 80)->nullable();
            $table->integer('board_id')->nullable();
            $table->integer('zila_id')->nullable();
            $table->integer('upazila_id')->nullable();
            $table->tinyInteger('is_sms_send')->nullable()->comment('1=sent,0=not sent');
            $table->string('role', 10)->nullable();
            $table->string('sequential', 6)->nullable();
            $table->integer('year')->nullable();
            $table->string('password')->nullable();
            $table->integer('pin')->nullable();
            $table->tinyInteger('login_allowed')->nullable()->comment('1=allowed,0=not allowed');
            $table->timestamp('pin_expire_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('password_changed_at')->nullable();
            $table->tinyInteger('user_type_id')->nullable()->comment('1=teacher,2=student,3=institute,4=native');
            $table->tinyInteger('rec_status')->default(1)->comment('1=active,0=inactive');
            $table->rememberToken();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_institutes');
    }
};
