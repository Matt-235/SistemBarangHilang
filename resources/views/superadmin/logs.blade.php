<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-yellow-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-3 md:mb-4 text-sm md:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Activity Logs
                </div>

                <h2 class="text-3xl md:text-5xl font-black tracking-tight leading-none text-black">
                    Log Aktivitas
                    Sistem
                </h2>

                <p class="mt-2 md:mt-3 text-base md:text-lg font-bold text-gray-700">
                    Pantau seluruh aktivitas pengguna dan perubahan sistem secara realtime.
                </p>

            </div>

            <div class="inline-flex items-center px-5 py-3 md:px-6 md:py-4 bg-pink-300 border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]">
                {{ $logs->total() }} Total Log
            </div>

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
            <!-- TABLE CARD -->
            <!-- ===================================================== -->

            <div class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                <!-- HEADER -->
                <div class="p-4 md:p-6 border-b-4 border-black bg-blue-400">

                    <div class="flex items-center justify-between flex-wrap gap-4">

                        <div>

                            <h3 class="text-2xl md:text-3xl font-black tracking-tight text-black">
                                Riwayat Aktivitas
                            </h3>

                            <p class="font-bold text-gray-800 mt-1 md:mt-2 text-sm md:text-base">
                                Semua aktivitas pengguna tersimpan secara otomatis.
                            </p>

                        </div>

                        <div class="px-3 py-2 md:px-4 md:py-2 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] text-sm md:text-base inline-flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Live Monitoring
                        </div>

                    </div>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[750px] md:min-w-[900px]">

                        <thead class="bg-black text-white">

                            <tr>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Waktu
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Pengguna
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Aktivitas
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Detail
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($logs as $log)

                                <tr class="border-b-4 border-black hover:bg-gray-100 transition-all duration-200">

                                    <!-- WAKTU -->
                                    <td class="p-3 md:p-5 whitespace-nowrap">

                                        <div class="inline-flex flex-col px-3 py-2 md:px-4 md:py-3 bg-yellow-300 border-4 border-black rounded-2xl shadow-[4px_4px_0px_#000]">

                                            <span class="text-xs md:text-sm font-black text-black">
                                                {{ $log->waktu->format('d M Y') }}
                                            </span>

                                            <span class="text-base md:text-lg font-black text-black mt-1">
                                                {{ $log->waktu->format('H:i:s') }}
                                            </span>

                                        </div>

                                    </td>

                                    <!-- USER -->
                                    <td class="p-3 md:p-5">

                                        <div class="flex items-center gap-3 md:gap-4">

                                            <div class="w-12 h-12 md:w-16 md:h-16 bg-pink-300 border-4 border-black rounded-2xl flex items-center justify-center text-lg md:text-2xl font-black shadow-[4px_4px_0px_#000] shrink-0">

                                                {{ strtoupper(substr($log->pengguna, 0, 1)) }}

                                            </div>

                                            <div>

                                                <h4 class="text-lg md:text-xl font-black text-black">
                                                    {{ $log->pengguna }}
                                                </h4>

                                                <div class="mt-2 inline-flex px-2 py-1 md:px-3 md:py-1 bg-white border-4 border-black rounded-full text-xs font-black shadow-[3px_3px_0px_#000]">

                                                    {{ $log->user ? ucfirst($log->user->role) : 'User Dihapus' }}

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <!-- AKTIVITAS -->
                                    <td class="p-3 md:p-5">

                                        <div class="inline-flex items-center px-3 py-2 md:px-4 md:py-3 bg-lime-300 border-4 border-black rounded-2xl text-sm md:text-base font-black shadow-[4px_4px_0px_#000]">

                                             {{ $log->aktivitas }}

                                        </div>

                                    </td>

                                    <!-- DETAIL -->
                                    <td class="p-3 md:p-5">

                                        <div class="bg-[#f6f6f6] border-4 border-black rounded-3xl p-4 md:p-5 shadow-[4px_4px_0px_#000]">

                                            <p class="font-bold text-gray-800 leading-relaxed text-sm md:text-base">
                                                {{ $log->detail_aktivitas }}
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="p-8 md:p-16 text-center">

                                        <div class="max-w-md mx-auto">

                                            <div class="w-24 h-24 md:w-28 md:h-28 mx-auto mb-4 md:mb-6 bg-yellow-300 border-4 border-black rounded-3xl flex items-center justify-center shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]">
                                                <svg class="w-12 h-12 md:w-14 md:h-14 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>

                                            <h3 class="text-2xl md:text-3xl font-black mb-2 md:mb-3">
                                                Belum Ada Log
                                            </h3>

                                            <p class="font-bold text-gray-600 text-sm md:text-base">
                                                Aktivitas sistem akan muncul di sini secara otomatis.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="p-4 md:p-6 border-t-4 border-black bg-white">

                    {{ $logs->links() }}

                </div>

            </div>

        </div>

    </div>

</x-app-layout>