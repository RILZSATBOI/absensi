<x-app-layout :title="__('Absensi')">
     <x-slot name="header">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               {{ __('Daftar Absensi Guru') }}
          </h2>
     </x-slot>

     <div class="py-12">
          <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
               <div class="bg-white shadow-md sm:rounded-lg p-6">
                    <a href="{{ route('absensiguru.create') }}"
                         class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                         + Tambah Absensi
                    </a>
                    <div class="overflow-x-auto">
                         <table class="w-full mt-4 border border-gray-200">
                              <thead>
                                   <tr class="bg-gray-200">
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Guru</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                                   </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                    </div>
                    @forelse($absensiguru as $absensi)
                    <tr class="border-t">
                         <td class="px-6 py-4">{{ $absensi->guru->nama }}</td>
                         <td class="px-6 py-4">{{ $absensi->tanggal }}</td>
                         <td class="px-6 py-4">{{ $absensi->status }}</td>
                         <td class="px-6 py-4">{{ $absensi->keterangan}}</td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="4" class="text-center py-4">Belum ada data absensi</td>
                    </tr>
                    @endforelse
                    </tbody>
                    </table>
               </div>
          </div>
     </div>
</x-app-layout>