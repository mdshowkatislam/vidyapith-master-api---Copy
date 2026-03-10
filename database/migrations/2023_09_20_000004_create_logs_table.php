<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogsTable extends Migration
{
    public function up()
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('method')->nullable();
            $table->string('models')->nullable();
            $table->string('remote_address')->nullable();
            $table->string('url')->nullable();
            $table->text('headers')->nullable();
            $table->text('body')->nullable();
            $table->timestamps();
        });
    }
}
