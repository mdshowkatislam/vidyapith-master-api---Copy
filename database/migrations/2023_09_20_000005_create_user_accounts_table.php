<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserAccountsTable extends Migration
{
    public function up()
    {
        Schema::create('user_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_no')->nullable();
            $table->bigInteger('caid')->unique();
            $table->string('index_no')->nullable();
            $table->bigInteger('eiin')->nullable();
            $table->bigInteger('pdsid')->nullable();
            $table->bigInteger('suid')->nullable();
            $table->bigInteger('year')->nullable();
            $table->bigInteger('class_id')->nullable();
            $table->bigInteger('zila_id')->nullable();
            $table->bigInteger('upazila_id')->nullable();
            $table->string('sequential')->nullable();
            $table->string('password')->nullable();
            $table->string('pin')->nullable();
            $table->tinyInteger('login_allowed')->nullable();
            $table->timestamp('pin_expire_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('is_sms_send')->nullable();
            $table->rememberToken();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['index_no']);
            $table->index(['eiin']);
            $table->index(['pdsid']);
            $table->index(['suid']);
            $table->index(['year', 'zila_id', 'upazila_id']);
            $table->index(['sequential', 'pdsid', 'suid']);
        });
    }
}
