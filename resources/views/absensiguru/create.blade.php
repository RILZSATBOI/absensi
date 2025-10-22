<x-app-layout>
     <x-slot name="header">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               Tambah Absensi Guru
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
                    <form action="{{ route('absensiguru.store') }}" method="POST" class="space-y-4">
                         @csrf

                         {{-- Pilih guru --}}
                         <div>
                              <label for="guru_id" class="block font-medium text-gray-700">Guru</label>
                              <select name="guru_id" id="guru_id"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                   <option value="">-- Pilih Guru --</option>
                                   @foreach ($guru as $g)
                                   <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                                   @endforeach
                              </select>
                         </div>

                         {{-- Tanggal --}}
                         <div>
                              <label for="tanggal" class="block font-medium text-gray-700">Tanggal</label>
                              <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                         </div>

                         {{-- Status --}}
                         <div>
                              <label for="status" class="block font-medium text-gray-700">Status</label>
                              <select name="status" id="status"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                   <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                   <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                                   <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                   <option value="Alpa" {{ old('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                              </select>
                         </div>

                         {{-- Keterangan (Penting: Pastikan name="keterangan" ada) --}}
                         <div>
                              <label for="keterangan" class="block font-medium text-gray-700">Keterangan Tambahan (Opsional)</label>
                              {{-- Field ini akan mengirim data ke Controller --}}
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