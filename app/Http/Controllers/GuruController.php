<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;

class GuruController extends Controller
{
     /**
      * Display a listing of the resource.
      */
     public function index(Request $request)
     {
          $guru = Guru::with('mapel')->get();

          $search = $request->input('search');

          $query = Guru::query();

          if ($search) {
               $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
          }
          $guru = $query->paginate(10);
          return view('guru.index', compact('guru', 'search'));
     }

     /**
      * Show the form for creating a new resource.
      */
     public function create()
     {
          $mapel = Mapel::all();
          return view('guru.create', compact('mapel'));
     }

     /**
      * Store a newly created resource in storage.
      */
     public function store(Request $request)
     {
          // Perbaikan di baris ini
          $request->validate([
               'nama' => 'required|string|max:255',
               'nip' => 'required|string|max:20|unique:guru,nip', // 'siswas' diganti menjadi 'siswa'
               'mapel_id' => 'required|exists:mapel,id',
          ]);

          Guru::create($request->all());

          return redirect()->route('guru.index')->with('success', 'Guru berhasil ditambahkan');
     }

     /**
      * Display the specified resource.
      */
     public function show(string $id)
     {
          $guru = Guru::with('mapel')->findOrFail($id);
          return view('guru.show', compact('guru'));
     }

     public function edit(Guru $guru)
     {
          $mapel = Mapel::all();
          return view('guru.edit', compact('guru', 'mapel'));
     }

     public function update(Request $request, Guru $guru)
     {

          // Baris ini sudah benar, tetapi saya pastikan lagi untuk Anda
          $request->validate([
               'nama' => 'required|string|max:255',
               'nip' => 'required|string|max:50|unique:guru,nip,' . $guru->id,
               'mapel_id' => 'required|exists:mapel,id',
          ]);

          $guru->update($request->all());

          return redirect()->route('guru.index')->with('success', 'Data guru berhasil diupdate');
     }

     public function destroy(Guru $guru)
     {
          $guru->delete();

          return redirect()->route('guru.index')->with('success', 'Guru berhasil dihapus');
     }
}
