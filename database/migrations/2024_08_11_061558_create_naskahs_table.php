<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNaskahsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('naskahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penulis_id');
            $table->string('naskah'); // Untuk menyimpan nama file PDF
            $table->string('link_ebook')->nullable(); // Penulis dapat mengisi sendiri
            $table->timestamps();

            // Foreign key untuk menghubungkan naskah dengan penulis
            $table->foreign('penulis_id')->references('id_penulis')->on('penulis')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('naskahs');
    }
}
