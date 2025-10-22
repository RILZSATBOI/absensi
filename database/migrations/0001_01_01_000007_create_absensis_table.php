<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsensisTable extends Migration
{
     public function up()
     {
          Schema::create('absensis', function (Blueprint $table) {
               $table->id();
               $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
               $table->date('tanggal');
               $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa']);
               $table->text('keterangan')->nullable();
               $table->timestamps();
          });
     }

     public function down()
     {
          Schema::dropIfExists('absensis');
     }
};
