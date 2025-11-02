<x-app-layout>
     <x-slot name="header">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               {{ __('Tambah Guru') }}
          </h2>
     </x-slot>
     <div class="py-12">
          <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
               <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form action="{{ route('guru.store') }}" method="POST" class="space-y-6">
                         @csrf
                         <!-- Nama -->
                         <div>
                              <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                              <input type="text" name="nama" id="nama" required
                                   class="p-2 mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm 
                                      focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                         </div>
                         <!-- NIP -->
                         <div>
                              <label for="nis" class="block text-sm font-medium text-gray-700">NIP</label>
                              <input type="text" name="nip" id="nip" required
                                   class="p-2 mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm 
                                      focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                         </div>
                         <!-- Mapel -->
                         <div>
                              <label for="mapel_id" class="block text-sm font-medium text-gray-700">Mapel</label>
                              <select name="mapel_id" id="mapel_id" required
                                   class="p-2 mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm 
                                       focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                   <option value="">-- Pilih Mapel --</option>
                                   @foreach ($mapel as $m)
                                   <option value="{{ $m->id }}">{{ $m->nama}}</option>
                                   @endforeach
                              </select>
                         </div>
                         <!-- Tombol -->
                         <div class="flex justify-end">
                              <a href="{{ route('guru.index') }}"
                                   class="mr-3 inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent 
                                  rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest 
                                  hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                   Batal
                              </a>
                              <button type="submit"
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent 
                                       rounded-md font-semibold text-xs text-white uppercase tracking-widest 
                                       hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                   Simpan
                              </button>
                         </div>
                    </form>
               </div>
          </div>
     </div>
</x-app-layout>