<x-app-layout :title="__('Siswa')">
     <x-slot name="header">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               {{ __('Daftar Siswa') }}
          </h2>
     </x-slot>

     <div class="py-12">
          <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
               <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <!-- Header Section with Button and Search -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                         {{-- Tombol Tambah Siswa HANYA MUNCUL UNTUK ADMIN --}}
                         @if (auth()->user()->role == 'admin')
                         <a href="{{ route('siswa.create') }}"
                              class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                              </svg>
                              Tambah Siswa
                         </a>
                         @else
                         {{-- Beri ruang kosong agar search bar tetap di kanan --}}
                         <div class="w-48"></div>
                         @endif

                         <!-- Search Form (Bisa dilihat semua role) -->
                         <form action="{{ route('siswa.index') }}" method="GET" class="w-full sm:w-auto">
                              <div class="flex items-center">
                                   <div class="relative flex-1 sm:w-64">
                                        <input type="text"
                                             name="search"
                                             placeholder="Cari nama atau NIS..."
                                             class="form-input w-full pl-10 pr-4 py-2 border border-gray-300 rounded-l-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                             value="{{ $search ?? '' }}">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                             <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                             </svg>
                                        </div>
                                   </div>
                                   <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-r-md transition duration-150">
                                        Cari
                                   </button>
                              </div>
                         </form>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                         <table class="w-full border border-gray-200">
                              <thead>
                                   <tr class="bg-gray-200">
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama siswa</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                   </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                                   @foreach ($siswa as $item)
                                   <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->nama }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->nis }}</td>
                                        {{-- Gunakan null coalescing operator untuk jaga-jaga jika relasi kelas null --}}
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->kelas->nama ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                             <div class="flex items-center gap-3">

                                                  {{-- Tombol Detail bisa dilihat semua role --}}
                                                  <a href="{{ route('siswa.show', $item->id) }}"
                                                       class="text-blue-500 hover:text-blue-700 font-medium">
                                                       Detail
                                                  </a>

                                                  {{-- Tombol Edit dan Hapus HANYA MUNCUL UNTUK ADMIN --}}
                                                  @if (auth()->user()->role == 'admin')
                                                  <a href="{{ route('siswa.edit', $item->id) }}"
                                                       class="text-yellow-500 hover:text-yellow-700 font-medium">
                                                       Edit
                                                  </a>
                                                  <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                                                       @csrf
                                                       @method('DELETE')
                                                       <button type="submit" class="text-red-500 hover:text-red-700 font-medium">
                                                            Hapus
                                                       </button>
                                                  </form>
                                                  @endif

                                             </div>
                                        </td>
                                   </tr>
                                   @endforeach
                              </tbody>
                         </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6 border-t border-gray-200 pt-4">
                         {{ $siswa->appends(['search' => $search])->links() }}
                    </div>
               </div>
          </div>
     </div>
</x-app-layout>