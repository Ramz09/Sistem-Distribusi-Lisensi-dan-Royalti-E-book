<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPenerbitIdToNaskahsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('naskahs', function (Blueprint $table) {
            // Menambahkan kolom penerbit_id setelah kolom penulis_id
            $table->unsignedBigInteger('penerbit_id')->nullable()->after('penulis_id');
            
            // Menambahkan foreign key constraint
            $table->foreign('penerbit_id')->references('id')->on('penerbits')->onDelete('cascade');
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
            // Menghapus foreign key constraint
            $table->dropForeign(['penerbit_id']);
            
            // Menghapus kolom penerbit_id
            $table->dropColumn('penerbit_id');
        });
    }
}

