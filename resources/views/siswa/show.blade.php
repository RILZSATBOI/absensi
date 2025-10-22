<x-app-layout>
     <x-slot name="header">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               {{ __('Detail Siswa') }}
          </h2>
     </x-slot>
     <div class="py-12">
          <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
               <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                    <div>
                         <h3 class="text-lg font-semibold text-gray-900">{{ $siswa->nama }}</h3>
                    </div>
                    <div class="space-y-2 text-gray-700">
                         <p><span class="font-medium">NIS:</span> {{ $siswa->nis }}</p>
                         <p><span class="font-medium">Kelas:</span> {{ $siswa->kelas->nama ?? '-' }}</p>
                         <p><span class="font-medium">Dibuat:</span> {{ $siswa->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="flex gap-2 pt-4">
                         <a href="{{ route('siswa.index') }}"
                              class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent 
                              rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest 
                              hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                              Kembali
                         </a>
                         <a href="{{ route('siswa.edit', $siswa->id) }}"
                              class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent 
                              rounded-md font-semibold text-xs text-white uppercase tracking-widest 
                              hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                              Edit
                         </a>
                    </div>
               </div>
          </div>
     </div>
</x-app-layout>