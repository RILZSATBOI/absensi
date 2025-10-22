<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiGuru extends Model
{
     use HasFactory;

     protected $table = 'absensiguru';

     protected $fillable = [
          'guru_id',
          'tanggal',
          'status',
          'keterangan',
     ];

     // Relasi: absensi ini milik satu siswa
     public function guru()
     {
          return $this->belongsTo(Guru::class);
     }
}
