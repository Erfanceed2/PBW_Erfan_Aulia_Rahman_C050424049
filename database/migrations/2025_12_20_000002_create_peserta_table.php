<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('PESERTA', function (Blueprint $table) {
            $table->increments('ID_PESERTA');
            $table->string('NAMA_PESERTA', 100);
            $table->string('EMAIL', 100)->unique();
            $table->string('NO_HP', 15);
            $table->string('INSTANSI', 100);
        });
    }

    public function down()
    {
        Schema::dropIfExists('PESERTA');
    }
};
