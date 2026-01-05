<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('TIKET', function (Blueprint $table) {
            $table->increments('ID_TIKET');
            $table->unsignedInteger('ID_SEMINAR');
            $table->string('JENIS_TIKET', 50);
            $table->decimal('HARGA', 10, 2);
            $table->text('FASILITAS');

            $table->foreign('ID_SEMINAR')->references('ID_SEMINAR')->on('SEMINAR')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('TIKET');
    }
};
