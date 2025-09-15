<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLicensesTable extends Migration
{
    public function up()
    {
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaksi_id');
            $table->unsignedBigInteger('pelanggan_id');
            $table->unsignedBigInteger('ebook_id');
            $table->string('link_ebook');
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable(); // Null for permanent license
            $table->enum('status', ['valid', 'expired']);
            $table->integer('duration')->comment('Duration in months'); // 0 means permanent
            $table->timestamps();

            $table->foreign('transaksi_id')->references('id')->on('transaksi_ebooks')->onDelete('cascade');
            $table->foreign('pelanggan_id')->references('id')->on('pelanggans')->onDelete('cascade');
            $table->foreign('ebook_id')->references('id')->on('ebooks')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('licenses');
    }
}
