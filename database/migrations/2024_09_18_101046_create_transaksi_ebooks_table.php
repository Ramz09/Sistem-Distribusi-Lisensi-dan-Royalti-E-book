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
        Schema::create('transaksi_ebooks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id');
            $table->unsignedBigInteger('ebook_id');
            $table->unsignedBigInteger('penerbit_id');
            $table->integer('jumlah_1_bulan')->default(0);
            $table->integer('jumlah_12_bulan')->default(0);
            $table->integer('jumlah_permanen')->default(0);
            $table->string('bukti_pembayaran');
            $table->integer('total_harga');
            $table->string('status')->default('Pending');
            $table->timestamps();
    
            $table->foreign('pelanggan_id')->references('id')->on('pelanggans')->onDelete('cascade');
            $table->foreign('ebook_id')->references('id')->on('ebooks')->onDelete('cascade');
            $table->foreign('penerbit_id')->references('id')->on('penerbits')->onDelete('cascade');
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_ebooks');
    }
};
