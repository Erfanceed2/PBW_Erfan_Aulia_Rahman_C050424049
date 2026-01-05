<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('PEMBICARA', function (Blueprint $table) {
            $table->increments('ID_PEMBICARA');
            $table->unsignedInteger('ID_SEMINAR');
            $table->string('NAMA_PEMBICARA', 100);
            $table->string('KEAHLIAN', 100);
            $table->string('INSTITUSI', 100);

            $table->foreign('ID_SEMINAR')->references('ID_SEMINAR')->on('SEMINAR')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('PEMBICARA');
    }
};
