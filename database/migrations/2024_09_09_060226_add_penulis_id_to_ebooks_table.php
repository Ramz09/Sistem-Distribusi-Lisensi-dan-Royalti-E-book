<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->unsignedBigInteger('penulis_id')->nullable(); // nullable jika tidak wajib
            $table->foreign('penulis_id')->references('id_penulis')->on('penulis')->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->dropForeign(['penulis_id']);
            $table->dropColumn('penulis_id');
        });
    }
};
