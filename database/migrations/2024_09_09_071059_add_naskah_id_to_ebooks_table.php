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
        $table->unsignedBigInteger('naskah_id')->nullable(); // Tambahkan kolom naskah_id sebagai foreign key
        
        // Jika ingin ada foreign key constraint:
        $table->foreign('naskah_id')->references('id')->on('naskahs')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('ebooks', function (Blueprint $table) {
        $table->dropForeign(['naskah_id']);
        $table->dropColumn('naskah_id');
    });
}

};
