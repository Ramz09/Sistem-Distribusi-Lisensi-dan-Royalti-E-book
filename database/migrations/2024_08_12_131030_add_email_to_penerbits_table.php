<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailToPenerbitsTable extends Migration
{
    public function up()
    {
        Schema::table('penerbits', function (Blueprint $table) {
            $table->string('email_penerbit')->after('no_telepon_penerbit')->unique();
        });
    }

    public function down()
    {
        Schema::table('penerbits', function (Blueprint $table) {
            $table->dropColumn('email_penerbit');
        });
    }
}