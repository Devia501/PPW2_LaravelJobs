<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                    <p class="font-bold">Gagal!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8 border-b border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ $job->title }}</h1>
                            <div class="flex items-center mt-2 text-gray-600 gap-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    {{ $job->company }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $job->location }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="block text-sm text-gray-500">Gaji Ditawarkan</span>
                            <span class="text-xl font-bold text-emerald-600">
                                Rp {{ number_format($job->salary, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2 prose max-w-none">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi Pekerjaan</h3>
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">
                            {{ $job->description }}
                        </p>
                    </div>

                    <div class="md:col-span-1">
                        @auth
                            @if(auth()->user()->role !== 'admin')
                                <div class="bg-blue-50 p-6 rounded-xl border border-blue-100 shadow-sm sticky top-6">
                                    <h3 class="text-lg font-bold text-blue-900 mb-2">Tertarik Melamar?</h3>
                                    <p class="text-sm text-blue-700 mb-4">Silakan unggah CV terbaru Anda dalam format PDF.</p>

                                    <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">File CV (PDF, Max 2MB)</label>
                                            <input type="file" name="cv" required accept=".pdf"
                                                   class="block w-full text-sm text-gray-500
                                                          file:mr-4 file:py-2 file:px-4
                                                          file:rounded-full file:border-0
                                                          file:text-sm file:font-semibold
                                                          file:bg-blue-600 file:text-white
                                                          hover:file:bg-blue-700
                                                          cursor-pointer border rounded-lg bg-white">
                                        </div>
                                        <button type="submit" 
                                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition shadow-md transform hover:-translate-y-0.5">
                                            🚀 Kirim Lamaran
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="bg-gray-100 p-4 rounded text-center text-gray-500 text-sm">
                                    Admin tidak dapat melamar.
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>