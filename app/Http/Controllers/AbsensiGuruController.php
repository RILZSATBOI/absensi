<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbsensiGuru;
use App\Models\Guru;

class AbsensiGuruController extends Controller
{
     public function index()
     {
          $absensiguru = AbsensiGuru::with('guru')->get();
          return view('absensiguru.index', compact('absensiguru'));
     }
     public function store(Request $request)
     {
          $request->validate([
               'guru_id' => 'required|exists:guru,id',
               'tanggal' => 'required|date',
               'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
               'keterangan' => 'nullable|string|max:255',
          ]);

          AbsensiGuru::create($request->all());

          return redirect()->route('absensiguru.index')->with('success', 'Absensi berhasil ditambahkan!');
     }

     public function create()
     {
          $guru = Guru::all(); // ambil semua guru
          return view('absensiguru.create', compact('guru'));
     }
}
