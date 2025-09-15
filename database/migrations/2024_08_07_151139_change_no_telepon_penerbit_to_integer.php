<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeNoTeleponPenerbitToInteger extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('penerbits', function (Blueprint $table) {
            $table->unsignedBigInteger('no_telepon_penerbit')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('penerbits', function (Blueprint $table) {
            $table->string('no_telepon_penerbit')->change();
        });
    }
}
