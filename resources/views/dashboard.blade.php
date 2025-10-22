<x-app-layout :title="__('Dashboard')">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <div class="text-sm text-slate-500 font-medium">
                {{ now()->format('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- QUICK STATS SECTION - SISWA --}}
            <div class="mb-8">
                <h3 class="text-lg font-bold text-slate-700 mb-4">Data Siswa</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                    {{-- Total Siswa Card --}}
                    <div class="group relative overflow-hidden bg-gradient-to-br from-white to-blue-50/50 shadow-lg hover:shadow-2xl rounded-2xl p-6 border border-blue-100/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/10 to-blue-600/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div class="relative flex items-center space-x-4">
                            <div class="p-4 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Total Siswa</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalSiswa }}</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-blue-100">
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                                Terdaftar aktif
                            </p>
                        </div>
                    </div>

                    {{-- Hadir Hari Ini Card --}}
                    <div class="group relative overflow-hidden bg-gradient-to-br from-white to-green-50/50 shadow-lg hover:shadow-2xl rounded-2xl p-6 border border-green-100/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/10 to-green-600/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div class="relative flex items-center space-x-4">
                            <div class="p-4 bg-gradient-to-br from-green-500 to-green-600 text-white rounded-2xl shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Hadir Hari Ini</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $hadirHariIni }}</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-green-100">
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Update real-time
                            </p>
                        </div>
                    </div>

                    {{-- Tidak Hadir Card --}}
                    <div class="group relative overflow-hidden bg-gradient-to-br from-white to-red-50/50 shadow-lg hover:shadow-2xl rounded-2xl p-6 border border-red-100/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/10 to-red-600/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div class="relative flex items-center space-x-4">
                            <div class="p-4 bg-gradient-to-br from-red-500 to-red-600 text-white rounded-2xl shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Tidak Hadir</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $tidakHadir }}</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-red-100">
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                Perlu perhatian
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- QUICK STATS SECTION - GURU --}}
            <div class="mb-8">
                <h3 class="text-lg font-bold text-slate-700 mb-4">Data Guru</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                    {{-- Total Guru Card --}}
                    <div class="group relative overflow-hidden bg-gradient-to-br from-white to-indigo-50/50 shadow-lg hover:shadow-2xl rounded-2xl p-6 border border-indigo-100/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-indigo-400/10 to-indigo-600/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div class="relative flex items-center space-x-4">
                            <div class="p-4 bg-gradient-to-br from-indigo-500 to-indigo-600 text-white rounded-2xl shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Total Guru</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalGuru }}</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-indigo-100">
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                                Terdaftar aktif
                            </p>
                        </div>
                    </div>

                    {{-- Hadir Hari Ini Guru Card --}}
                    <div class="group relative overflow-hidden bg-gradient-to-br from-white to-emerald-50/50 shadow-lg hover:shadow-2xl rounded-2xl p-6 border border-emerald-100/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-400/10 to-emerald-600/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div class="relative flex items-center space-x-4">
                            <div class="p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-2xl shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Hadir Hari Ini</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $hadirGuruHariIni ?? 0 }}</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-emerald-100">
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Update real-time
                            </p>
                        </div>
                    </div>

                    {{-- Tidak Hadir Guru Card --}}
                    <div class="group relative overflow-hidden bg-gradient-to-br from-white to-rose-50/50 shadow-lg hover:shadow-2xl rounded-2xl p-6 border border-rose-100/50 transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-rose-400/10 to-rose-600/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                        <div class="relative flex items-center space-x-4">
                            <div class="p-4 bg-gradient-to-br from-rose-500 to-rose-600 text-white rounded-2xl shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Tidak Hadir</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $tidakHadirGuru ?? 0 }}</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-rose-100">
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                Perlu perhatian
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>