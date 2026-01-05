<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('SEMINAR', function (Blueprint $table) {
            $table->increments('ID_SEMINAR');
            $table->string('JUDUL_SEMINAR', 150);
            $table->string('TEMA', 100);
            $table->date('TANGGAL');
            $table->string('LOKASI', 150);
        });
    }

    public function down()
    {
        Schema::dropIfExists('SEMINAR');
    }
};
