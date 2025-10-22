<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
     {
          Schema::create('guru', function (Blueprint $table) {
               $table->id();
               $table->string('nama');
               $table->string('nip');
               $table->foreignId('mapel_id')
                    ->constrained('mapel')
                    ->cascadeOnDelete(); // biar kalo mapel dihapus, guru ikut kehapus
               $table->timestamps();
          });
     }

     public function down(): void
     {
          Schema::dropIfExists('guru');
     }
};
