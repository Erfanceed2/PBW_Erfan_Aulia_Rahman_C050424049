<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('PENDAFTARAN', function (Blueprint $table) {
            $table->unsignedInteger('ID_SEMINAR');
            $table->unsignedInteger('ID_PESERTA');

            $table->primary(['ID_SEMINAR', 'ID_PESERTA']);

            $table->foreign('ID_SEMINAR')->references('ID_SEMINAR')->on('SEMINAR')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('ID_PESERTA')->references('ID_PESERTA')->on('PESERTA')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('PENDAFTARAN');
    }
};
