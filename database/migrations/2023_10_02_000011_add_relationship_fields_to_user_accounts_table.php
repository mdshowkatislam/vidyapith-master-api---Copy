<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToUserAccountsTable extends Migration
{
    public function up()
    {
        Schema::table('user_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('user_type_id')->nullable();
            // $table->foreign('user_type_id', 'user_type_fk_9065103')->references('id')->on('user_types');
            $table->index(['user_type_id']);
        });
    }
}
