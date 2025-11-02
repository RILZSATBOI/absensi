<x-app-layout>
     <x-slot name="header">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               Tambah Absensi
          </h2>
     </x-slot>

     <div class="py-12">
          <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
               <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    {{-- Flash Message (Notifikasi Berhasil) --}}
                    @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg" role="alert">
                         {{ session('success') }}
                    </div>
                    @endif

                    {{-- === TAMBAHKAN BLOK INI === --}}
                    {{-- Flash Message (Notifikasi Error Waktu/Duplikat) --}}
                    @if (session('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg" role="alert">
                         {!! session('error') !!}
                    </div>
                    @endif
                    {{-- === AKHIR BLOK TAMBAHAN === --}}


                    {{-- Alert validasi error --}}
                    @if ($errors->any())
                    <div class="mb-4 p-4 text-red-600 bg-red-50 rounded-lg border border-red-200">
                         <p class="font-bold">Terjadi Kesalahan:</p>
                         <ul class="list-disc list-inside mt-1">
                              @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                              @endforeach
                         </ul>
                    </div>
                    @endif

                    {{-- Form tambah absensi --}}
                    <form action="{{ route('absensis.store') }}" method="POST" class="space-y-4">
                         @csrf

                         {{-- Pilih siswa --}}
                         <div>
                              <label for="siswa_id" class="block font-medium text-gray-700">Siswa</label>
                              <select name="siswa_id" id="siswa_id"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                   <option value="">-- Pilih Siswa --</option>
                                   @foreach ($siswa as $s)
                                   {{-- 'old()' akan memilih siswa yang sebelumnya dipilih jika terjadi error --}}
                                   <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                                   @endforeach
                              </select>
                         </div>

                         {{-- Tanggal --}}
                         <div>
                              <label for="tanggal" class="block font-medium text-gray-700">Tanggal</label>
                              {{-- 
                                   Perubahan di sini: 
                                   1. Menambahkan 'max' agar tidak bisa memilih tanggal di masa depan.
                                   2. Menggunakan zona waktu 'Asia/Jakarta' agar akurat.
                              --}}
                              <input type="date" name="tanggal" id="tanggal" 
                                   value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                         </div>

                         {{-- Status --}}
                         <div>
                              <label for="status" class="block font-medium text-gray-700">Status</label>
                              <select name="status" id="status"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                   {{-- 'old()' akan memilih status yang sebelumnya dipilih --}}
                                   <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                   <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                                   <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                   <option value="Alpa" {{ old('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                              </select>
                         </div>

                         {{-- Keterangan --}}
                         <div>
                              <label for="keterangan" class="block font-medium text-gray-700">Keterangan Tambahan (Opsional)</label>
                              <textarea name="keterangan" id="keterangan" rows="3"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Contoh: Sakit demam, Izin ada acara keluarga.">{{ old('keterangan') }}</textarea>
                         </div>

                         {{-- Tombol --}}
                         <div class="flex gap-2 pt-4">
                              <a href="{{ route('absensis.index') }}"
                                   class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition duration-150 ease-in-out">
                                   Kembali
                              </a>
                              <button type="submit"
                                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-150 ease-in-out font-semibold shadow-md">
                                   Simpan Absensi
                              </button>
                         </div>
                    </form>

               </div>
          </div>
     </div>
</x-app-layout>

