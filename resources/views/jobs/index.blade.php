{{-- Halaman Index Lowongan (Daftar Lowongan) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Daftar Lowongan') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Temukan karir impianmu di sini</p>
            </div>
            @if(Auth::user()->role === 'admin')
                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold border border-indigo-200">
                    Mode Admin
                </span>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Notifikasi --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-6 flex items-center p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg shadow-sm">
                    <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-green-700 font-medium text-sm">{{ session('success') }}</div>
                    <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            {{-- PANEL ADMIN --}}
            @if(Auth::user()->role === 'admin')
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl mb-8 border border-indigo-100">
                    <div class="bg-indigo-50/50 px-6 py-4 border-b border-indigo-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <h3 class="text-lg font-bold text-indigo-900">Control Center</h3>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row gap-6 justify-between items-start">
                            {{-- Tombol Aksi Utama --}}
                            <div class="flex gap-3 flex-wrap">
                                <a href="{{ route('jobs.create') }}"
                                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold text-sm hover:bg-indigo-700 transition shadow-sm hover:shadow-md">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    Tambah Lowongan
                                </a>

                                <a href="{{ route('jobs.template') }}"
                                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg font-semibold text-sm hover:bg-gray-50 transition shadow-sm">
                                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Download Template
                                </a>
                            </div>

                            {{-- Form Import --}}
                            <div class="w-full md:w-1/2 bg-gray-50 p-4 rounded-xl border border-gray-200">
                                <form action="{{ route('jobs.import') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Mass Import Data</label>
                                    <div class="flex gap-2">
                                        <input type="file" name="file" required 
                                               class="block w-full text-sm text-gray-500
                                                      file:mr-4 file:py-2 file:px-4
                                                      file:rounded-lg file:border-0
                                                      file:text-xs file:font-semibold
                                                      file:bg-indigo-100 file:text-indigo-700
                                                      hover:file:bg-indigo-200
                                                      cursor-pointer border rounded-lg bg-white">
                                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-semibold text-sm hover:bg-emerald-700 transition shadow-sm">
                                            Import
                                        </button>
                                    </div>
                                    @error('file')
                                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                    @enderror
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- LIST LOWONGAN --}}
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-800">
                        Lowongan Tersedia
                    </h3>
                    <span class="text-sm text-gray-500">Menampilkan {{ $jobs->count() }} lowongan</span>
                </div>
                
                <div class="grid grid-cols-1 gap-6">
                    @forelse ($jobs as $job)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-200 overflow-hidden">
                            <div class="p-6 flex flex-col md:flex-row justify-between gap-6">
                                
                                {{-- Info Lowongan --}}
                                <div class="flex-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h4 class="text-xl font-bold text-gray-900 mb-2 hover:text-indigo-600 transition">
                                                <a href="{{ route('jobs.show', $job->id) }}">{{ $job->title }}</a>
                                            </h4>
                                            
                                            <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-4">
                                                <span class="flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                    {{ $job->company ?? 'Perusahaan tidak Disebutkan' }}
                                                </span>
                                                <span class="flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                    {{ $job->location ?? 'Lokasi tidak tersedia' }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="hidden md:block text-right">
                                            <span class="block text-xs text-gray-400 uppercase tracking-wider">Gaji Penawaran</span>
                                            <span class="text-lg font-bold text-emerald-600">
                                                Rp {{ number_format($job->salary ?? 0, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Gaji Mobile View --}}
                                    <div class="md:hidden mb-4">
                                        <span class="text-lg font-bold text-emerald-600">
                                            Rp {{ number_format($job->salary ?? 0, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Tombol Aksi --}}
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-6 min-w-[200px] justify-center">
                                    
                                    <a href="{{ route('jobs.show', $job->id) }}" 
                                       class="w-full sm:w-auto text-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition shadow-sm">
                                        Lihat Detail
                                    </a>

                                    @if(Auth::user()->role === 'admin')
                                        <div class="flex gap-2 w-full sm:w-auto">
                                            <a href="{{ route('applications.index', $job->id) }}" 
                                               title="Lihat Pelamar"
                                               class="flex-1 sm:flex-none justify-center inline-flex items-center px-3 py-2 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                            </a>

                                            <a href="{{ route('jobs.edit', $job->id) }}" 
                                               title="Edit Lowongan"
                                               class="flex-1 sm:flex-none justify-center inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>

                                            <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" 
                                                  onsubmit="return confirm('Anda yakin ingin menghapus lowongan ini?');" class="flex-1 sm:flex-none">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus"
                                                        class="w-full justify-center inline-flex items-center px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">Belum ada lowongan tersedia</h3>
                            <p class="mt-1 text-gray-500">Silakan kembali lagi nanti atau hubungi administrator.</p>
                            @if(Auth::user()->role === 'admin')
                                <div class="mt-6">
                                    <a href="{{ route('jobs.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                        </svg>
                                        Buat Lowongan Pertama
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $jobs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>