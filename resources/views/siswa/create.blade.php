<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Siswa') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('siswa.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <!-- Nama -->
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="nama" id="nama" required
                            class="p-2 mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm 
                                      focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <!-- NIS -->
                    <div>
                        <label for="nis" class="block text-sm font-medium text-gray-700">NIS</label>
                        <input type="text" name="nis" id="nis" required
                            class="p-2 mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm 
                                      focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <!-- Kelas -->
                    <div>
                        <label for="kelas_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                        <select name="kelas_id" id="kelas_id" required
                            class="p-2 mt-1 block w-full rounded-md border-2 border-gray-300 shadow-sm 
                                       focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama}}</option>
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