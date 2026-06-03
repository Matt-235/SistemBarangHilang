<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-pink-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-3 md:mb-4 text-sm md:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    Superadmin Panel
                </div>

                <h2 class="text-3xl md:text-5xl font-black tracking-tight leading-none text-black">
                    Dashboard
                    Superadmin
                </h2>

                <p class="mt-2 md:mt-3 text-base md:text-lg font-bold text-gray-700">
                    Kelola seluruh pengguna, laporan, dan aktivitas sistem Lost & Found.
                </p>

            </div>

            <a href="{{ route('superadmin.users.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 md:px-6 md:py-4 bg-yellow-300 border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]
               hover:-translate-y-1 hover:translate-x-1
               active:translate-y-1 active:translate-x-1 active:shadow-none
               transition-all duration-200">

                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 5v14m-7-7h14"/>
                </svg>
                Tambah Pengguna

            </a>

        </div>

    </x-slot>

    <div class="py-6 md:py-10 bg-[#f6f6f6] min-h-screen overflow-x-hidden relative">

        <!-- ===================================================== -->
        <!-- FLOATING DECORATION -->
        <!-- ===================================================== -->

        <div class="fixed top-24 left-8 w-28 h-28 bg-pink-300 border-4 border-black rounded-3xl rotate-12 hidden xl:block z-[1] shadow-[6px_6px_0px_#000]"></div>

        <div class="fixed bottom-10 right-10 w-40 h-40 bg-blue-400 border-4 border-black rounded-full hidden xl:block z-[1] shadow-[6px_6px_0px_#000]"></div>

        <div class="fixed top-[45%] left-[5%] w-20 h-20 bg-yellow-300 border-4 border-black rounded-full hidden 2xl:block z-[1] shadow-[5px_5px_0px_#000]"></div>

        <!-- ===================================================== -->
        <!-- CONTENT -->
        <!-- ===================================================== -->

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- ===================================================== -->
            <!-- STATS -->
            <!-- ===================================================== -->

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">

                <!-- USERS -->
                <div class="bg-pink-300 border-4 border-black rounded-[2rem] p-5 md:p-7 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]
                            hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <div class="text-xs md:text-sm font-black uppercase tracking-wider text-black">
                                Total Pengguna
                            </div>

                            <div class="mt-3 md:mt-4 text-4xl md:text-6xl font-black leading-none text-black">
                                {{ $total_users }}
                            </div>

                            <a href="{{ route('superadmin.users.index') }}"
                               class="inline-flex items-center mt-4 md:mt-6 px-3 py-2 md:px-4 md:py-3 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000]
                               hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base">

                                Kelola Pengguna
                                <svg class="w-4 h-4 md:w-5 md:h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>

                            </a>

                        </div>

                        <div class="w-16 h-16 md:w-20 md:h-20 bg-white border-4 border-black rounded-3xl flex items-center justify-center shadow-[4px_4px_0px_#000] shrink-0">
                            <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>

                    </div>

                </div>

                <!-- LAPORAN -->
                <div class="bg-blue-400 border-4 border-black rounded-[2rem] p-5 md:p-7 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]
                            hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <div class="text-xs md:text-sm font-black uppercase tracking-wider text-black">
                                Total Laporan
                            </div>

                            <div class="mt-3 md:mt-4 text-4xl md:text-6xl font-black leading-none text-black">
                                {{ $total_laporans }}
                            </div>

                            <div class="mt-4 md:mt-6 px-3 py-2 md:px-4 md:py-3 bg-white border-4 border-black rounded-2xl font-black inline-flex shadow-[4px_4px_0px_#000] text-sm md:text-base">
                                Sistem Aktif
                            </div>

                        </div>

                        <div class="w-16 h-16 md:w-20 md:h-20 bg-white border-4 border-black rounded-3xl flex items-center justify-center shadow-[4px_4px_0px_#000] shrink-0">
                            <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2.5"/>
                                <path d="M3 9h18M9 21V9" stroke-width="2.5"/>
                            </svg>
                        </div>

                    </div>

                </div>

                <!-- LOG -->
                <div class="bg-lime-300 border-4 border-black rounded-[2rem] p-5 md:p-7 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]
                            hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <div class="text-xs md:text-sm font-black uppercase tracking-wider text-black">
                                Aktivitas Sistem
                            </div>

                            <div class="mt-3 md:mt-4 text-4xl md:text-6xl font-black leading-none text-black">
                                {{ $total_logs }}
                            </div>

                            <a href="{{ route('superadmin.logs.index') }}"
                               class="inline-flex items-center mt-4 md:mt-6 px-3 py-2 md:px-4 md:py-3 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000]
                               hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base">

                                Lihat Log
                                <svg class="w-4 h-4 md:w-5 md:h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>

                            </a>

                        </div>

                        <div class="w-16 h-16 md:w-20 md:h-20 bg-white border-4 border-black rounded-3xl flex items-center justify-center shadow-[4px_4px_0px_#000] shrink-0">
                            <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>

                    </div>

                </div>

            </div>

            <!-- ===================================================== -->
            <!-- QUICK ACTION -->
            <!-- ===================================================== -->

            <div class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                <!-- HEADER -->
                <div class="p-4 md:p-6 border-b-4 border-black bg-yellow-300">

                    <div class="flex items-center justify-between flex-wrap gap-4">

                        <div>

                            <h3 class="text-2xl md:text-3xl font-black tracking-tight text-black">
                                Akses Cepat
                            </h3>

                            <p class="font-bold text-gray-700 mt-1 md:mt-2 text-sm md:text-base">
                                Shortcut untuk fitur penting superadmin.
                            </p>

                        </div>

                        <div class="px-3 py-2 md:px-4 md:py-2 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] text-sm md:text-base inline-flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Quick Menu
                        </div>

                    </div>

                </div>

                <!-- BODY -->
                <div class="p-5 md:p-8 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">

                    <!-- CARD -->
                    <a href="{{ route('superadmin.users.create') }}"
                       class="group bg-pink-300 border-4 border-black rounded-3xl p-5 md:p-6 shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]
                       hover:-translate-y-2 hover:translate-x-2 hover:shadow-none
                       transition-all duration-200">

                        <div class="w-12 h-12 md:w-16 md:h-16 bg-white border-4 border-black rounded-2xl flex items-center justify-center mb-4 md:mb-5 shadow-[4px_4px_0px_#000]">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14m-7-7h14"/>
                            </svg>
                        </div>

                        <h4 class="text-xl md:text-2xl font-black mb-2 md:mb-3">
                            Tambah Pengguna
                        </h4>

                        <p class="font-bold text-gray-800 text-sm md:text-base">
                            Buat akun baru untuk admin, user, atau superadmin.
                        </p>

                    </a>

                    <!-- CARD -->
                    <a href="{{ route('superadmin.users.index') }}"
                       class="group bg-blue-400 border-4 border-black rounded-3xl p-5 md:p-6 shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]
                       hover:-translate-y-2 hover:translate-x-2 hover:shadow-none
                       transition-all duration-200">

                        <div class="w-12 h-12 md:w-16 md:h-16 bg-white border-4 border-black rounded-2xl flex items-center justify-center mb-4 md:mb-5 shadow-[4px_4px_0px_#000]">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>

                        <h4 class="text-xl md:text-2xl font-black mb-2 md:mb-3">
                            Kelola Pengguna
                        </h4>

                        <p class="font-bold text-gray-800 text-sm md:text-base">
                            Edit role, data akun, dan manajemen pengguna sistem.
                        </p>

                    </a>

                    <!-- CARD -->
                    <a href="{{ route('superadmin.logs.index') }}"
                       class="group bg-lime-300 border-4 border-black rounded-3xl p-5 md:p-6 shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]
                       hover:-translate-y-2 hover:translate-x-2 hover:shadow-none
                       transition-all duration-200">

                        <div class="w-12 h-12 md:w-16 md:h-16 bg-white border-4 border-black rounded-2xl flex items-center justify-center mb-4 md:mb-5 shadow-[4px_4px_0px_#000]">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>

                        <h4 class="text-xl md:text-2xl font-black mb-2 md:mb-3">
                            Log Aktivitas
                        </h4>

                        <p class="font-bold text-gray-800 text-sm md:text-base">
                            Pantau seluruh aktivitas dan perubahan sistem.
                        </p>

                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>