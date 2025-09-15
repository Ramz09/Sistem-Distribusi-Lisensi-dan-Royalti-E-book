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
    Schema::table('transaksi_ebooks', function (Blueprint $table) {
        $table->unsignedBigInteger('user_id')->after('id'); // Tambah kolom user_id
        $table->enum('role_user', ['pembaca', 'pelanggan'])->after('user_id'); // Tambah kolom role_user
    });
}

public function down()
{
    Schema::table('transaksi_ebook', function (Blueprint $table) {
        $table->dropColumn('user_id');
        $table->dropColumn('role_user');
    });
}

};
