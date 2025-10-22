<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsensiguruTable extends Migration
{
     public function up()
     {
          Schema::create('absensiguru', function (Blueprint $table) {
               $table->id();
               $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade');
               $table->date('tanggal');
               $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa']);
               $table->text('keterangan')->nullable();
               $table->timestamps();
          });
     }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensiguru');
    }
};
