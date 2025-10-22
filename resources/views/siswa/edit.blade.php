<x-app-layout>
     <x-slot name="header">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               {{ __('Edit Siswa') }}
          </h2>
     </x-slot>
     <div class="py-12">
          <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
               <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-6">
                         @csrf
                         @method('PUT')
                         <!-- Nama -->
                         <div>
                              <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                              <input type="text" name="nama" id="nama"
                                   value="{{ $siswa->nama }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                      focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                         </div>
                         <!-- NIS -->
                         <div>
                              <label for="nis" class="block text-sm font-medium text-gray-700">NIS</label>
                              <input type="text" name="nis" id="nis"
                                   value="{{ $siswa->nis }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                      focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                         </div>
                         <!-- Kelas -->
                         <div>
                              <label for="kelas_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                              <select name="kelas_id" id="kelas_id" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                       focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                   @foreach ($kelas as $k)
                                   <option value="{{ $k->id }}" {{ $k->id == $siswa->kelas_id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                   </option>
                                   @endforeach
                              </select>
                         </div>
                         <!-- Tombol -->
                         <div class="flex justify-end">
                              <a href="{{ route('siswa.index') }}"
                                   class="mr-3 inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent 
                                  rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest 
                                  hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                   Batal
                              </a>
                              <button type="submit"
                                   class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent 
                                       rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest 
                                       hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                   Update
                              </button>
                         </div>
                    </form>
               </div>
          </div>
     </div>
</x-app-layout>