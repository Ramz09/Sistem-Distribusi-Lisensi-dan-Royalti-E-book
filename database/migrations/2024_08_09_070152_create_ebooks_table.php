<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEbooksTable extends Migration
{
    public function up()
    {
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->year('tahun_terbit');
            $table->string('penulis');
            $table->decimal('harga_1_bulan', 8, 2);
            $table->decimal('harga_12_bulan', 8, 2);
            $table->decimal('harga_permanen', 8, 2);
            $table->unsignedBigInteger('penerbit_id');
            $table->decimal('persentase_royalti', 5, 2);
            $table->string('cover')->nullable(); // Path gambar cover
            $table->string('link_ebook')->nullable(); // Path file PDF
            $table->text('sinopsis');
            $table->timestamps();

            $table->foreign('penerbit_id')->references('id')->on('penerbits')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ebooks');
    }
}