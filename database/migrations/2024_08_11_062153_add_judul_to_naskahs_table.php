<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJudulToNaskahsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('naskahs', function (Blueprint $table) {
            $table->string('judul')->after('penulis_id'); // Tambahkan kolom 'judul' setelah 'penulis_id'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('naskahs', function (Blueprint $table) {
            $table->dropColumn('judul');
        });
    }
}