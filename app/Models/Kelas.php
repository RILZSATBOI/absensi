<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
     use HasFactory;

     // Nama tabel kalau kamu pakai nama "kelas" (nggak perlu ini sebenernya, Laravel otomatis ngerti)
     protected $table = 'kelas';

     // Kolom yang bisa diisi (buat mass assignment)
     protected $fillable = [
          'nama_kelas',
     ];

     // Relasi: satu kelas punya banyak siswa
     public function siswa()
     {
          return $this->hasMany(Siswa::class);
     }
}
