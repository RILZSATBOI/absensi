<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
     public function index()
     {
          // Total semua siswa
          $totalSiswa = Siswa::count();

          // Hari ini
          $today = Carbon::today();

          // Jumlah siswa hadir hari ini
          $hadirHariIni = Absensi::whereDate('tanggal', $today)
               ->where('status', 'Hadir')
               ->count();

          // Jumlah siswa tidak hadir hari ini
          $tidakHadir = Absensi::whereDate('tanggal', $today)
               ->whereIn('status', ['Alpa', 'Izin', 'Sakit'])
               ->count();

          return view('dashboard', compact('totalSiswa', 'hadirHariIni', 'tidakHadir'));
     }
}