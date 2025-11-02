<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbsensiGuru;
use App\Models\Guru;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
// Import aturan validasi jika Anda memutuskan untuk menggunakannya lagi
// use App\Rules\ValidAbsensiToken; 

class AbsensiGuruController extends Controller
{
     /**
      * Menampilkan daftar absensi guru (untuk Admin)
      */
     public function index(Request $request)
     {
          $query = AbsensiGuru::with('guru')->latest('tanggal');

          if ($request->filled('search')) {
               $query->whereHas('guru', function ($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->search . '%');
               });
          }

          $absensiguru = $query->paginate(15)->withQueryString();
          $search = $request->input('search'); // Anda perlu ini untuk form search

          // --- PERBAIKAN 1 ---
          // Variabel di compact() harus cocok dengan nama variabel di atas ($absensiguru)
          // dan harus cocok dengan yang diharapkan di view (jika view Anda pakai $absensiguru)
          return view('absensiguru.index', compact('absensiguru', 'search'));
     }

     /**
      * Menampilkan form untuk menambah satu absensi guru (manual oleh Admin)
      */
     public function create()
     {
          // --- PERBAIKAN 2 ---
          // View 'absensiguru.create' Anda menggunakan loop "@foreach ($guru as $g)"
          // jadi variabelnya harus 'guru' (singular)
          $guru = Guru::orderBy('nama')->get();
          return view('absensiguru.create', compact('guru'));
     }

     /**
      * Menyimpan satu data absensi guru (manual oleh Admin)
      */
     public function store(Request $request)
     {
          $request->validate([
               // --- PERBAIKAN 3 ---
               // Tabel Anda bernama 'guru', bukan 'gurus'
               'guru_id' => 'required|exists:guru,id',
               'tanggal' => 'required|date|before_or_equal:today',
               'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
               'keterangan' => 'nullable|string|max:255',
          ], [
               'tanggal.before_or_equal' => 'Anda tidak bisa memasukkan absensi untuk tanggal di masa depan.'
          ]);

          $tanggalInput = Carbon::parse($request->tanggal);
          $today = Carbon::today('Asia/Jakarta');

          $existingAttendance = AbsensiGuru::where('guru_id', $request->guru_id)
               ->where('tanggal', $tanggalInput)
               ->first();

          if ($existingAttendance) {
               return back()->withInput()->with('error', 'Guru ini sudah diabsen pada tanggal tersebut.');
          }

          if ($tanggalInput->isSameDay($today) && $request->status == 'Hadir') {
               $now = Carbon::now('Asia/Jakarta');
               $startTime = $today->copy()->setTime(7, 0, 0);
               $endTime = $today->copy()->setTime(8, 0, 0);

               if (!$now->between($startTime, $endTime, true)) {
                    return back()->withInput()->with('error', 'Absensi "Hadir" untuk HARI INI hanya bisa diinput antara pukul 07:00 dan 08:00.');
               }
          }

          AbsensiGuru::create($request->all());

          return redirect()->route('absensiguru.index')->with('success', 'Absensi guru berhasil ditambahkan!');
     }

     /**
      * Menampilkan form untuk mengedit absensi guru (Admin)
      */
     public function edit(AbsensiGuru $absensiGuru) // Menggunakan Route Model Binding
     {
          // View 'absensiguru.edit' Anda mungkin mengharapkan $guru (singular)
          $guru = Guru::orderBy('nama')->get();

          // --- PERBAIKAN 4 ---
          // Nama folder view Anda 'absensiguru', bukan 'absensi_gurus'
          return view('absensiguru.edit', compact('absensiGuru', 'guru'));
     }

     /**
      * Menyimpan perubahan data absensi guru (Admin)
      */
     public function update(Request $request, AbsensiGuru $absensiGuru)
     {
          $request->validate([
               // --- PERBAIKAN 5 ---
               // Tabel Anda bernama 'guru', bukan 'gurus'
               'guru_id' => 'required|exists:guru,id',
               'tanggal' => 'required|date|before_or_equal:today',
               'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
               'keterangan' => 'nullable|string|max:255',
          ]);

          $tglRequest = Carbon::parse($request->tanggal);
          $tglLama = Carbon::parse($absensiGuru->tanggal);

          if ($request->guru_id != $absensiGuru->guru_id || !$tglRequest->isSameDay($tglLama)) {
               $existing = AbsensiGuru::where('guru_id', $request->guru_id)
                    ->where('tanggal', $request->tanggal)
                    ->first();
               if ($existing) {
                    return back()->withInput()->with('error', 'Guru ini sudah diabsen pada tanggal tersebut.');
               }
          }

          $absensiGuru->update($request->all());

          return redirect()->route('absensiguru.index')->with('success', 'Absensi guru berhasil diperbarui.');
     }


     /**
      * Menghapus data absensi guru (Hanya Admin)
      */
     public function destroy(AbsensiGuru $absensiGuru)
     {
          $absensiGuru->delete();
          return redirect()->route('absensiguru.index')->with('success', 'Data absensi guru berhasil dihapus.');
     }

     // --- BAGIAN ABSENSI MANDIRI GURU ---

     /**
      * Menampilkan halaman absensi mandiri untuk GURU
      */
     public function createMandiri()
     {
          $user = Auth::user();
          // Pastikan Anda sudah membuat relasi 'guru()' di model User
          if (!$user->guru) {
               return redirect()->route('dashboard')->with('error', 'Akun Anda tidak terhubung dengan data guru.');
          }

          $guru = $user->guru;
          $today = Carbon::today('Asia/Jakarta');
          $now = Carbon::now('Asia/Jakarta');

          $startTime = $today->copy()->setTime(7, 0, 0);
          $endTime = $today->copy()->setTime(8, 0, 0);

          $isWithinTime = $now->between($startTime, $endTime, true);

          $existingAbsensi = AbsensiGuru::where('guru_id', $guru->id)
               ->where('tanggal', $today)
               ->first();

          // Pastikan Anda memiliki view di: resources/views/absensiguru/mandiri.blade.php
          return view('absensiguru.mandiri', [
               'guru' => $guru,
               'today' => $today->format('Y-m-d'),
               'isWithinTime' => $isWithinTime,
               'alreadyCheckedIn' => $existingAbsensi,
               'existingAbsensi' => $existingAbsensi,
          ]);
     }

     /**
      * Menyimpan data absensi mandiri dari GURU
      */
     public function storeMandiri(Request $request)
     {
          $user = Auth::user();
          $today = Carbon::today('Asia/Jakarta');
          $now = Carbon::now('Asia/Jakarta');

          if (!$user->guru) {
               return back()->with('error', 'Akun Anda tidak terhubung dengan profil guru.');
          }

          $secure_guru_id = $user->guru->id;

          $startTime = $today->copy()->setTime(7, 0, 0);
          $endTime = $today->copy()->setTime(8, 0, 0);
          if (!$now->between($startTime, $endTime, true)) {
               return back()->with('error', 'Waktu absensi sudah habis (07:00 - 08:00).');
          }

          $existingAbsensi = AbsensiGuru::where('guru_id', $secure_guru_id)
               ->where('tanggal', $today)
               ->first();
          if ($existingAbsensi) {
               return back()->with('error', 'Anda sudah melakukan absensi hari ini.');
          }

          // Validasi tanpa token (sesuai permintaan terakhir Anda)
          $request->validate([
               'status' => 'required|in:Hadir,Izin,Sakit',
               'keterangan' => 'nullable|string|max:255',
          ]);

          AbsensiGuru::create([
               'guru_id' => $secure_guru_id,
               'tanggal' => $today,
               'status' => $request->status,
               'keterangan' => $request->keterangan,
          ]);

          // --- PERBAIKAN 6 ---
          // Nama route Anda (dari web.php) seharusnya 'absensi.guru.mandiri'
          return redirect()->route('absensi.guru.mandiri')->with('success', 'Absensi berhasil dicatat!');
     }
}
