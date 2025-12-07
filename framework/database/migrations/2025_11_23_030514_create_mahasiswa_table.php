<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up()
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();                 // primary key -> id
            $table->string('nim');        // nim mahasiswa
            $table->integer('id_pri');    // relasi ke tabel pribadi
            $table->integer('id_pro');    // relasi ke tabel progdi
            $table->timestamps();         // created_at, updated_at
        });
    }

    /**
     * Rollback migration.
     */
    public function down()
    {
        Schema::dropIfExists('mahasiswas');
    }
};
