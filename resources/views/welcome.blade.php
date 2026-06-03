<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Barang Hilang & Ditemukan</title>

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

<body class="bg-[#f6f6f6] text-black overflow-x-hidden">

    <!-- ===================================================== -->
    <!-- NAVBAR -->
    <!-- ===================================================== -->
    <nav x-data="{ open: false }" class="sticky top-0 z-50 border-b-4 border-black bg-yellow-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <div class="w-12 h-12 rounded-xl border-4 border-black bg-pink-300 shadow-[4px_4px_0px_#000] flex items-center justify-center text-xl font-black">
                        LF
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="text-xl md:text-2xl font-black tracking-tight">
                            Lost & Found
                        </h1>
                        <p class="text-xs font-bold">
                            Smart Campus System
                        </p>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="#fitur" class="font-bold hover:underline hover:-translate-y-1 transition-all duration-200">
                        Fitur
                    </a>
                    <a href="#statistik" class="font-bold hover:underline hover:-translate-y-1 transition-all duration-200">
                        Statistik
                    </a>
                    <a href="#cara-kerja" class="font-bold hover:underline hover:-translate-y-1 transition-all duration-200">
                        Cara Kerja
                    </a>
                    <a href="#laporan" class="font-bold hover:underline hover:-translate-y-1 transition-all duration-200">
                        Laporan
                    </a>
                </div>

                <!-- Tombol Auth Desktop -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="px-5 py-3 rounded-xl border-4 border-black bg-lime-300 font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-5 py-3 rounded-xl border-4 border-black bg-white font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="hidden sm:block px-5 py-3 rounded-xl border-4 border-black bg-blue-400 font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                            Register
                        </a>
                    @endauth
                </div>

                <!-- Tombol Hamburger (Mobile) -->
                <button @click="open = !open" class="md:hidden p-3 border-4 border-black rounded-xl bg-white shadow-[4px_4px_0px_#000]">
                    <!-- Ikon garis tiga (hamburger) -->
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <!-- Ikon silang (close) -->
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Menu Mobile (Toggle Alpine) -->
            <div x-show="open" x-transition class="md:hidden border-t-4 border-black pt-4 pb-6 space-y-4">
                <a href="#fitur" @click="open = false" class="block px-4 py-3 border-4 border-black rounded-xl bg-white font-black shadow-[4px_4px_0px_#000]">
                    Fitur
                </a>
                <a href="#statistik" @click="open = false" class="block px-4 py-3 border-4 border-black rounded-xl bg-white font-black shadow-[4px_4px_0px_#000]">
                    Statistik
                </a>
                <a href="#cara-kerja" @click="open = false" class="block px-4 py-3 border-4 border-black rounded-xl bg-white font-black shadow-[4px_4px_0px_#000]">
                    Cara Kerja
                </a>
                <a href="#laporan" @click="open = false" class="block px-4 py-3 border-4 border-black rounded-xl bg-white font-black shadow-[4px_4px_0px_#000]">
                    Laporan
                </a>
                <div class="pt-4 border-t-4 border-black space-y-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="block px-4 py-3 border-4 border-black rounded-xl bg-lime-300 font-black shadow-[4px_4px_0px_#000] text-center">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-3 border-4 border-black rounded-xl bg-white font-black shadow-[4px_4px_0px_#000] text-center">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="block px-4 py-3 border-4 border-black rounded-xl bg-blue-400 font-black shadow-[4px_4px_0px_#000] text-center">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ===================================================== -->
    <!-- HERO -->
    <!-- ===================================================== -->
    <section class="relative overflow-hidden py-16 md:py-20 lg:py-28">
        <!-- Hiasan background (disembunyikan di layar kecil) -->
        <div class="hidden sm:block absolute top-10 left-10 w-24 h-24 bg-pink-300 border-4 border-black rounded-3xl rotate-12"></div>
        <div class="hidden sm:block absolute bottom-10 right-10 w-32 h-32 bg-blue-400 border-4 border-black rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <!-- Kiri -->
                <div>
                    <div class="inline-flex items-center gap-2 mb-6 px-5 py-2 bg-white border-4 border-black rounded-full shadow-[4px_4px_0px_#000]">
                        <span class="w-3 h-3 rounded-full bg-red-500"></span>
                        <span class="font-black text-sm">
                            Sistem Pelaporan Modern Kampus
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl md:text-7xl font-black tracking-tight leading-none mb-6">
                        Sistem
                        <span class="bg-yellow-300 px-3 border-4 border-black inline-block rotate-[-2deg]">
                            Barang Hilang
                        </span>
                        & Ditemukan
                    </h1>

                    <p class="text-base md:text-xl font-bold text-gray-700 leading-relaxed mb-8 max-w-2xl">
                        Platform modern untuk melaporkan barang hilang,
                        menemukan barang, dan membantu mahasiswa kampus
                        terhubung lebih cepat.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        @guest
                            <a href="{{ route('register') }}"
                               class="px-8 py-4 rounded-2xl border-4 border-black bg-blue-400 text-lg font-black shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                                Mulai Sekarang
                            </a>
                        @endguest
                        <a href="#laporan"
                           class="px-8 py-4 rounded-2xl border-4 border-black bg-white text-lg font-black shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                            Lihat Laporan
                        </a>
                    </div>
                </div>

                <!-- Kanan -->
                <div class="relative">
                    <div class="bg-white border-4 border-black rounded-[2rem] p-6 md:p-8 shadow-[10px_10px_0px_#000] rotate-2">
                        <div class="space-y-5">
                            <!-- Card Laptop -->
                            <div class="bg-pink-300 border-4 border-black rounded-2xl p-5 shadow-[4px_4px_0px_#000]">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-black text-xl">
                                            Barang Hilang
                                        </p>
                                        <!-- <p class="font-bold">
                                            Laptop Asus ROG
                                        </p> -->
                                    </div>
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="2" y="3" width="20" height="14" rx="2" stroke-width="2"/>
                                        <path d="M8 21h8" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M12 17v4" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Card Dompet -->
                            <div class="bg-yellow-300 border-4 border-black rounded-2xl p-5 shadow-[4px_4px_0px_#000]">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-black text-xl">
                                            Barang Ditemukan
                                        </p>
                                        <!-- <p class="font-bold">
                                            Dompet Mahasiswa
                                        </p> -->
                                    </div>
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="7" width="18" height="13" rx="2" stroke-width="2"/>
                                        <path d="M3 10h18" stroke-width="2"/>
                                        <circle cx="8" cy="16" r="1.5" fill="currentColor"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Card Validasi -->
                            <div class="bg-blue-400 border-4 border-black rounded-2xl p-5 shadow-[4px_4px_0px_#000]">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-black text-xl">
                                            Diverifikasi Admin
                                        </p>
                                        <!-- <p class="font-bold">
                                            Diverifikasi Admin
                                        </p> -->
                                    </div>
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                        <path d="M9 12l2 2 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================== -->
    <!-- FITUR -->
    <!-- ===================================================== -->
    <section id="fitur" class="py-20 bg-red-400 border-y-4 border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-6xl font-black tracking-tight mb-5">
                    Fitur Unggulan
                </h2>
                <p class="text-lg font-bold max-w-2xl mx-auto">
                    Sistem modern yang membantu proses pelaporan barang
                    hilang dan ditemukan menjadi lebih cepat, aman,
                    dan efisien untuk seluruh mahasiswa kampus.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card 1: Upload -->
                <div class="bg-white border-4 border-black rounded-3xl p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="w-20 h-20 rounded-3xl bg-yellow-300 border-4 border-black flex items-center justify-center mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Upload Laporan</h3>
                    <p class="font-bold text-gray-700 leading-relaxed">
                        Pengguna dapat mengirim laporan barang hilang maupun barang ditemukan dengan proses yang cepat, mudah, dan modern.
                    </p>
                </div>
                <!-- Card 2: Search -->
                <div class="bg-yellow-300 border-4 border-black rounded-3xl p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="w-20 h-20 rounded-3xl bg-white border-4 border-black flex items-center justify-center mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" stroke-width="2.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-4.35-4.35"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Smart Search</h3>
                    <p class="font-bold text-gray-700 leading-relaxed">
                        Cari barang berdasarkan nama, kategori, atau jenis laporan agar proses pencarian barang menjadi lebih efektif.
                    </p>
                </div>
                <!-- Card 3: Shield -->
                <div class="bg-lime-300 border-4 border-black rounded-3xl p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="w-20 h-20 rounded-3xl bg-white border-4 border-black flex items-center justify-center mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Validasi Admin</h3>
                    <p class="font-bold text-gray-700 leading-relaxed">
                        Semua laporan diverifikasi oleh admin agar informasi yang tampil lebih valid, aman, dan terpercaya.
                    </p>
                </div>
                <!-- Card 4: Chart -->
                <div class="bg-blue-400 border-4 border-black rounded-3xl p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="w-20 h-20 rounded-3xl bg-white border-4 border-black flex items-center justify-center mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="12" width="4" height="9" rx="1" stroke-width="2.5"/>
                            <rect x="10" y="7" width="4" height="14" rx="1" stroke-width="2.5"/>
                            <rect x="17" y="3" width="4" height="18" rx="1" stroke-width="2.5"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Monitoring Real-Time</h3>
                    <p class="font-bold text-gray-700 leading-relaxed">
                        Pantau perkembangan laporan dan aktivitas sistem secara real-time langsung dari website.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================== -->
    <!-- STATISTIK -->
    <!-- ===================================================== -->
    <section id="statistik" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-6xl font-black tracking-tight mb-5">
                    Statistik Sistem
                </h2>
                <p class="text-lg font-bold text-gray-700 max-w-2xl mx-auto">
                    Data laporan barang hilang dan ditemukan yang telah diverifikasi dalam sistem.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Total -->
                <div class="bg-yellow-300 border-4 border-black rounded-[2rem] p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-5xl font-black leading-none">{{ $laporans->total() }}</p>
                            <h3 class="text-2xl font-black mt-3">Total Laporan</h3>
                        </div>
                        <div class="w-20 h-20 rounded-3xl bg-white border-4 border-black flex items-center justify-center">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2.5"/>
                                <path d="M3 9h18" stroke-width="2.5"/>
                                <path d="M9 21V9" stroke-width="2.5"/>
                            </svg>
                        </div>
                    </div>
                    <p class="font-bold text-gray-700">
                        Jumlah seluruh laporan barang yang masuk dan telah ditampilkan pada sistem.
                    </p>
                </div>

                <!-- Ditemukan -->
                <div class="bg-lime-300 border-4 border-black rounded-[2rem] p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-5xl font-black leading-none">{{ $laporans->where('jenis_laporan', 'ditemukan')->count() }}</p>
                            <h3 class="text-2xl font-black mt-3">Barang Ditemukan</h3>
                        </div>
                        <div class="w-20 h-20 rounded-3xl bg-white border-4 border-black flex items-center justify-center">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2.5"/>
                                <path d="M9 12l2 2 4-4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <p class="font-bold text-gray-700">
                        Total laporan barang ditemukan yang berhasil dipublikasikan.
                    </p>
                </div>

                <!-- Hilang -->
                <div class="bg-pink-300 border-4 border-black rounded-[2rem] p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-5xl font-black leading-none">{{ $laporans->where('jenis_laporan', 'hilang')->count() }}</p>
                            <h3 class="text-2xl font-black mt-3">Barang Hilang</h3>
                        </div>
                        <div class="w-20 h-20 rounded-3xl bg-white border-4 border-black flex items-center justify-center">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" stroke-width="2.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-4.35-4.35"/>
                            </svg>
                        </div>
                    </div>
                    <p class="font-bold text-gray-700">
                        Jumlah laporan barang hilang yang sedang dicari pemiliknya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================== -->
    <!-- CARA KERJA -->
    <!-- ===================================================== -->
    <section id="cara-kerja" class="py-20 bg-blue-400 border-y-4 border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-6xl font-black tracking-tight mb-5">
                    Cara Kerja
                </h2>
                <p class="text-lg font-bold max-w-2xl mx-auto">
                    Hanya dengan tiga langkah sederhana, pengguna dapat melaporkan dan menemukan barang lebih cepat.
                </p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="bg-white border-4 border-black rounded-3xl p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="w-20 h-20 rounded-3xl bg-yellow-300 border-4 border-black flex items-center justify-center text-3xl font-black mb-6">1</div>
                    <h3 class="text-3xl font-black mb-4">Buat Laporan</h3>
                    <p class="font-bold text-gray-700 leading-relaxed">
                        Pengguna mengisi data barang hilang atau barang ditemukan lengkap dengan foto dan deskripsi barang.
                    </p>
                </div>
                <!-- Step 2 -->
                <div class="bg-white border-4 border-black rounded-3xl p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="w-20 h-20 rounded-3xl bg-pink-300 border-4 border-black flex items-center justify-center text-3xl font-black mb-6">2</div>
                    <h3 class="text-3xl font-black mb-4">Validasi Admin</h3>
                    <p class="font-bold text-gray-700 leading-relaxed">
                        Admin akan memeriksa laporan terlebih dahulu sebelum ditampilkan ke publik untuk menjaga keamanan data.
                    </p>
                </div>
                <!-- Step 3 -->
                <div class="bg-white border-4 border-black rounded-3xl p-8 shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                    <div class="w-20 h-20 rounded-3xl bg-lime-300 border-4 border-black flex items-center justify-center text-3xl font-black mb-6">3</div>
                    <h3 class="text-3xl font-black mb-4">Temukan Barang</h3>
                    <p class="font-bold text-gray-700 leading-relaxed">
                        Pemilik barang dan penemu dapat saling terhubung lebih cepat melalui informasi kontak yang tersedia.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================== -->
    <!-- LAPORAN -->
    <!-- ===================================================== -->
    <section id="laporan" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <h2 class="text-4xl md:text-5xl font-black tracking-tight mb-3">
                    Laporan Terbaru
                </h2>
                <p class="text-lg font-bold text-gray-700">
                    Daftar barang hilang dan ditemukan terbaru.
                </p>
            </div>

            <!-- Filter -->
            <form action="{{ route('home') }}" method="GET" id="filter-form"
                  class="mb-12 bg-white border-4 border-black rounded-3xl p-6 shadow-[8px_8px_0px_#000]">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div>
                        <label class="block font-black mb-2">Cari Barang</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
                               class="w-full border-4 border-black rounded-2xl px-4 py-3 font-bold focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-black mb-2">Jenis Laporan</label>
                        <select name="jenis" class="w-full border-4 border-black rounded-2xl px-4 py-3 font-bold focus:outline-none">
                            <option value="">Semua</option>
                            <option value="hilang" {{ request('jenis') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                            <option value="ditemukan" {{ request('jenis') == 'ditemukan' ? 'selected' : '' }}>Ditemukan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-black mb-2">Kategori</label>
                        <select name="kategori" class="w-full border-4 border-black rounded-2xl px-4 py-3 font-bold focus:outline-none">
                            <option value="">Semua</option>
                            <option value="Elektronik" {{ request('kategori') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                            <option value="Dokumen" {{ request('kategori') == 'Dokumen' ? 'selected' : '' }}>Dokumen</option>
                            <option value="Aksesoris" {{ request('kategori') == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            <option value="Lainnya" {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit"
                                class="w-full px-5 py-3 rounded-2xl border-4 border-black bg-yellow-300 font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                            Filter
                        </button>
                        <a href="{{ route('home') }}#laporan"
                           class="px-5 py-3 rounded-2xl border-4 border-black bg-red-400 font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Daftar Laporan -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse ($laporans as $laporan)
                    <div class="bg-white border-4 border-black rounded-3xl overflow-hidden shadow-[8px_8px_0px_#000] hover:-translate-y-2 hover:translate-x-1 transition-all duration-200">
                        @if($laporan->foto)
                            <img src="{{ asset('storage/'.$laporan->foto) }}" alt="{{ $laporan->nama_barang }}"
                                 class="w-full h-56 object-cover border-b-4 border-black">
                        @else
                            <div class="w-full h-56 bg-gray-200 border-b-4 border-black flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5" fill="currentColor"/>
                                    <path d="M21 15l-5-5L5 21" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        @endif

                        <div class="p-6">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <h3 class="text-xl font-black leading-tight">{{ $laporan->nama_barang }}</h3>
                                <span class="px-3 py-1 border-4 border-black rounded-full text-xs font-black
                                    {{ $laporan->jenis_laporan == 'hilang' ? 'bg-red-400' : 'bg-lime-300' }}">
                                    {{ ucfirst($laporan->jenis_laporan) }}
                                </span>
                            </div>
                            <p class="font-bold text-gray-700 mb-5">
                                {{ Str::limit($laporan->deskripsi, 80) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-black">
                                    {{ $laporan->tanggal_kejadian->format('d M Y') }}
                                </span>
                                <a href="{{ route('laporan.show', $laporan->id_laporan) }}"
                                   class="px-4 py-2 bg-yellow-300 border-4 border-black rounded-xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white border-4 border-dashed border-black rounded-3xl p-16 text-center shadow-[8px_8px_0px_#000]">
                            <svg class="w-20 h-20 mx-auto mb-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2" stroke-dasharray="4 2"/>
                                <path d="M9 9h6" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <h3 class="text-3xl font-black mb-4">Belum Ada Laporan</h3>
                            <p class="font-bold text-gray-600">Data laporan barang akan muncul di sini.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $laporans->withQueryString()->links() }}
            </div>
        </div>
    </section>

    <!-- ===================================================== -->
    <!-- FOOTER -->
    <!-- ===================================================== -->
    <footer class="bg-black text-white border-t-4 border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="text-center font-bold">
                © {{ date('Y') }} Lost & Found System
            </div>
        </div>
    </footer>

    <!-- ===================================================== -->
    <!-- SCRIPT -->
    <!-- ===================================================== -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 90,
                        behavior: 'smooth'
                    });
                }
            });
        });

        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            filterForm.addEventListener('submit', function () {
                sessionStorage.setItem('scrollToLaporan', 'true');
            });
        }

        window.addEventListener('load', function () {
            if (sessionStorage.getItem('scrollToLaporan')) {
                sessionStorage.removeItem('scrollToLaporan');
                const laporanSection = document.getElementById('laporan');
                if (laporanSection) {
                    window.scrollTo({
                        top: laporanSection.offsetTop - 90,
                        behavior: 'smooth'
                    });
                }
            }
        });
    </script>
</body>
</html>