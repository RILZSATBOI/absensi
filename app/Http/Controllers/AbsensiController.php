<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi; 
use App\Models\Siswa;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with('siswa')->get();
        return view('absensis.index', compact('absensis'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id', 
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Absensi::create($request->all());

        return redirect()->route('absensis.index')->with('success', 'Absensi berhasil ditambahkan!');
    }

    public function create()
    {
        $siswa = Siswa::all(); // ambil semua siswa
        return view('absensis.create', compact('siswa'));
    }
}
