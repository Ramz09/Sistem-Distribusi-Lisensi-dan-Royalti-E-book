<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsernameAndUniqueConstraintToPenerbitTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('penerbits', function (Blueprint $table) {
            $table->string('username')->unique()->after('id'); // Adding the unique username column
            $table->unique('nama_penerbit'); // Making nama_penerbit column unique
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('penerbits', function (Blueprint $table) {
            $table->dropUnique(['username']); // Drop the unique constraint on username
            $table->dropColumn('username'); // Remove the username column
            $table->dropUnique(['nama_penerbit']); // Drop the unique constraint on nama_penerbit
        });
    }
}
