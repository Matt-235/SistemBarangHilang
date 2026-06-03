<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan: {{ $laporan->nama_barang }}</title>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Space Grotesk', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f6f6f6] text-black min-h-screen overflow-x-hidden">

    <!-- ===================================================== -->
    <!-- NAVBAR -->
    <!-- ===================================================== -->
    <nav class="sticky top-0 z-50 border-b-4 border-black bg-yellow-300">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="h-16 md:h-20 flex justify-between items-center gap-4">

                <!-- Logo -->
                <a href="{{ route('home') }}"
                   class="flex items-center gap-2 md:gap-3 shrink-0">

                    <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl border-4 border-black bg-pink-300 shadow-[4px_4px_0px_#000] flex items-center justify-center font-black text-lg md:text-xl">
                        LF
                    </div>

                    <div class="hidden sm:block">
                        <h1 class="text-xl md:text-2xl font-black tracking-tight">
                            Lost & Found
                        </h1>

                        <p class="text-xs font-bold">
                            Campus System
                        </p>
                    </div>

                </a>

                <!-- Navigation -->
                <div class="flex items-center gap-2 md:gap-3">

                    <a href="{{ route('home') }}"
                       class="px-3 py-2 md:px-5 md:py-3 bg-white border-4 border-black rounded-xl md:rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base inline-flex items-center gap-1 md:gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="hidden sm:inline">Kembali</span>
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 md:px-5 md:py-3 bg-blue-400 border-4 border-black rounded-xl md:rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base inline-flex items-center gap-1 md:gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2.5"/>
                                <path d="M3 9h18M9 21V9" stroke-width="2.5"/>
                            </svg>
                            <span class="hidden sm:inline">Dashboard</span>
                        </a>
                    @endauth

                </div>

            </div>

        </div>

    </nav>

    <!-- ===================================================== -->
    <!-- MAIN CONTENT -->
    <!-- ===================================================== -->
    <main class="py-6 md:py-10 lg:py-16">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid lg:grid-cols-5 gap-6 md:gap-8">

                <!-- ===================================================== -->
                <!-- IMAGE SECTION -->
                <!-- ===================================================== -->
                <div class="lg:col-span-3">

                    <div class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                        <!-- Header -->
                        <div class="p-4 md:p-6 border-b-4 border-black bg-blue-400">

                            <div class="flex flex-wrap items-center justify-between gap-3 md:gap-4">

                                <div>
                                    <p class="text-xs md:text-sm font-black mb-1 md:mb-2">
                                        DETAIL LAPORAN
                                    </p>

                                    <h1 class="text-2xl md:text-3xl lg:text-5xl font-black tracking-tight leading-none">
                                        {{ $laporan->nama_barang }}
                                    </h1>
                                </div>

                                <div class="flex flex-wrap gap-2">

                                    <!-- Jenis -->
                                    <span class="px-3 py-1 md:px-4 md:py-2 border-4 border-black rounded-full text-xs md:text-sm font-black
                                        {{ $laporan->jenis_laporan == 'hilang'
                                            ? 'bg-red-400'
                                            : 'bg-lime-300' }}">
                                        {{ strtoupper($laporan->jenis_laporan) }}
                                    </span>

                                    <!-- Status -->
                                    @if($laporan->status === 'selesai')

                                        <span class="px-3 py-1 md:px-4 md:py-2 border-4 border-black rounded-full text-xs md:text-sm font-black bg-yellow-300">
                                            SELESAI
                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>

                        <!-- Image -->
                        <div class="bg-[#ececec] border-b-4 border-black">

                            @if($laporan->foto)

                                <img
                                    src="{{ asset('storage/' . $laporan->foto) }}"
                                    alt="{{ $laporan->nama_barang }}"
                                    class="w-full h-64 sm:h-80 md:h-96 lg:h-[500px] object-contain"
                                >

                            @else

                                <div class="h-64 sm:h-80 md:h-96 lg:h-[500px] flex flex-col items-center justify-center">

                                    <div class="mb-3 md:mb-5">
                                        <svg class="w-20 h-20 md:w-32 md:h-32 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5" fill="currentColor"/>
                                            <path d="M21 15l-5-5L5 21" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>

                                    <p class="text-xl md:text-2xl font-black">
                                        Tidak Ada Foto
                                    </p>

                                </div>

                            @endif

                        </div>

                        <!-- Description -->
                        <div class="p-4 md:p-6 lg:p-8">

                            <div class="mb-6 md:mb-8">

                                <div class="inline-block px-3 py-1.5 md:px-4 md:py-2 bg-yellow-300 border-4 border-black rounded-2xl font-black mb-4 md:mb-5 shadow-[4px_4px_0px_#000] text-sm md:text-base">
                                    Deskripsi Barang
                                </div>

                                <div class="bg-[#f5f5f5] border-4 border-black rounded-3xl p-4 md:p-6">

                                    <p class="text-base md:text-lg font-bold leading-relaxed whitespace-pre-line">
                                        {{ $laporan->deskripsi }}
                                    </p>

                                </div>

                            </div>

                            <!-- Category -->
                            <div class="flex flex-wrap gap-3 md:gap-4">

                                <div class="inline-flex items-center gap-2 px-3 py-2 md:px-5 md:py-3 bg-pink-300 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] text-sm md:text-base">
                                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    {{ $laporan->kategori }}
                                </div>

                                <div class="inline-flex items-center gap-2 px-3 py-2 md:px-5 md:py-3 bg-lime-300 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] text-sm md:text-base">
                                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2" stroke-width="2.5"/>
                                        <path d="M16 2v4M8 2v4M3 10h18" stroke-width="2.5"/>
                                    </svg>
                                    {{ $laporan->tanggal_kejadian->format('d F Y') }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ===================================================== -->
                <!-- SIDEBAR -->
                <!-- ===================================================== -->
                <div class="lg:col-span-2 space-y-4 md:space-y-6">

                    <!-- Reporter Info -->
                    <div class="bg-white border-4 border-black rounded-[2rem] p-5 md:p-8 shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                        <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">

                            <div class="w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-yellow-300 border-4 border-black flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7 md:w-10 md:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-2xl md:text-3xl font-black tracking-tight">
                                    Pelapor
                                </h2>

                                <p class="font-bold text-gray-600 text-sm md:text-base">
                                    Informasi pengguna
                                </p>
                            </div>

                        </div>

                        <div class="space-y-4 md:space-y-5">

                            <!-- Nama -->
                            <div class="bg-pink-300 border-4 border-black rounded-3xl p-4 md:p-5 shadow-[4px_4px_0px_#000]">

                                <p class="text-xs md:text-sm font-black mb-2">
                                    NAMA PELAPOR
                                </p>

                                <h3 class="text-xl md:text-2xl font-black">
                                    {{ $laporan->user->nama }}
                                </h3>

                            </div>

                            <!-- Upload -->
                            <div class="bg-blue-400 border-4 border-black rounded-3xl p-4 md:p-5 shadow-[4px_4px_0px_#000]">

                                <p class="text-xs md:text-sm font-black mb-2">
                                    DILAPORKAN PADA
                                </p>

                                <h3 class="text-base md:text-lg font-black">
                                    {{ $laporan->tanggal_upload->format('d F Y H:i') }}
                                </h3>

                            </div>

                        </div>

                    </div>

                    <!-- Contact Info -->
                    <div class="bg-white border-4 border-black rounded-[2rem] p-5 md:p-8 shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                        <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">

                            <div class="w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-lime-300 border-4 border-black flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7 md:w-10 md:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-2xl md:text-3xl font-black tracking-tight">
                                    Kontak
                                </h2>

                                <p class="font-bold text-gray-600 text-sm md:text-base">
                                    Informasi pelapor
                                </p>
                            </div>

                        </div>

                        @auth

                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin')

                                <div class="bg-yellow-300 border-4 border-black rounded-3xl p-4 md:p-6 shadow-[4px_4px_0px_#000]">

                                    <p class="text-xs md:text-sm font-black mb-2">
                                        KONTAK PELAPOR
                                    </p>

                                    <p class="text-xl md:text-2xl font-black break-words">
                                        {{ $laporan->kontak }}
                                    </p>

                                </div>

                            @else

                                <div class="bg-red-400 border-4 border-black rounded-3xl p-4 md:p-6 shadow-[4px_4px_0px_#000]">

                                    <div class="mb-4 flex justify-center">
                                        <svg class="w-12 h-12 md:w-16 md:h-16 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="11" width="18" height="11" rx="2" stroke-width="2.5"/>
                                            <path d="M7 11V7a5 5 0 0110 0v4" stroke-width="2.5"/>
                                        </svg>
                                    </div>

                                    <h3 class="text-xl md:text-2xl font-black mb-3">
                                        Kontak Disembunyikan
                                    </h3>

                                    <p class="font-bold leading-relaxed text-sm md:text-base">
                                        Silahkan Ke Fakultas Teknik Untuk Mendapatkan Kontak Pelapor.
                                    </p>

                                </div>

                            @endif

                        @else   

                            <div class="bg-white border-4 border-black rounded-3xl p-4 md:p-6 shadow-[4px_4px_0px_#000]">

                                <div class="mb-4 flex justify-center">
                                    <svg class="w-12 h-12 md:w-16 md:h-16 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="11" width="18" height="11" rx="2" stroke-width="2.5"/>
                                        <path d="M7 11V7a5 5 0 0110 0v4" stroke-width="2.5"/>
                                    </svg>
                                </div>

                                <h3 class="text-xl md:text-2xl font-black mb-3">
                                    Login Diperlukan
                                </h3>

                                <p class="font-bold text-gray-700 mb-5 md:mb-6 text-sm md:text-base">
                                    Login terlebih dahulu untuk mengakses informasi lebih lanjut.
                                </p>

                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center px-5 py-3 md:px-6 md:py-3 bg-blue-400 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base">
                                    Login
                                </a>

                            </div>

                        @endauth

                    </div>

                    <!-- CTA -->
                    <div class="bg-yellow-300 border-4 border-black rounded-[2rem] p-5 md:p-8 shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                        <h2 class="text-3xl md:text-4xl font-black tracking-tight leading-none mb-4 md:mb-5 flex items-center gap-2">
                            Bantu Sebarkan Informasi
                            <svg class="w-8 h-8 md:w-10 md:h-10 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                            </svg>
                        </h2>

                        <p class="font-bold text-base md:text-lg mb-5 md:mb-6">
                            Semakin banyak yang melihat laporan ini,
                            semakin besar kemungkinan barang ditemukan.
                        </p>

                        <div class="flex flex-wrap gap-3 md:gap-4">

                            <a href="{{ route('home') }}"
                               class="inline-flex items-center px-4 py-2 md:px-5 md:py-3 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base">
                                Lihat Laporan Lain
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

</body>
</html>