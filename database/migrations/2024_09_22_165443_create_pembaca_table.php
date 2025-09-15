<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePembacaTable extends Migration
{
    public function up()
    {
        Schema::create('pembaca', function (Blueprint $table) {
            $table->id();
            $table->string('username_pembaca')->unique();
            $table->string('nama_pembaca');
            $table->string('email_pembaca')->unique();
            $table->string('password_pembaca');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembaca');
    }
}
