<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Mapel extends Model
{
     use HasFactory;

     // Nama tabel kalau kamu pakai nama "kelas" (nggak perlu ini sebenernya, Laravel otomatis ngerti)
     protected $table = 'mapel';

     // Kolom yang bisa diisi (buat mass assignment)
     protected $fillable = [
          'nama_mapel',
     ];

     // Relasi: satu kelas punya banyak siswa
     public function guru()
     {
          return $this->hasMany(Guru::class);
     }
}
