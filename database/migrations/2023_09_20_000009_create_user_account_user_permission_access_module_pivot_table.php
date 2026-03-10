<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserAccountUserPermissionAccessModulePivotTable extends Migration
{
    public function up()
    {
        Schema::create('user_account_user_permission_access_module', function (Blueprint $table) {
            $table->unsignedBigInteger('user_account_id');
            // $table->foreign('user_account_id', 'user_account_id_fk_9022967')->references('id')->on('user_accounts')->onDelete('cascade');
            $table->unsignedBigInteger('user_permission_access_module_id');
            // $table->foreign('user_permission_access_module_id', 'user_permission_access_module_id_fk_9022967')->references('id')->on('user_permission_access_modules')->onDelete('cascade');
        });
    }
}
