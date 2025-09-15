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
    Schema::create('penulis', function (Blueprint $table) {
        $table->id('id_penulis');
        $table->string('usernamepenulis')->unique();
        $table->string('namapenulis');
        $table->string('alamatpenulis');
        $table->integer('noteleponpenulis');
        $table->string('emailpenulis')->unique();
        $table->string('passwordpenulis');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penulis');
    }
};
