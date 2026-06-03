<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 md:gap-6">

            <div>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-blue-400 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-3 md:mb-4 text-sm md:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <circle cx="12" cy="12" r="3" stroke-width="2.5"/>
                    </svg>
                    Admin Dashboard
                </div>

                <h2 class="text-3xl md:text-5xl font-black tracking-tight leading-none text-black">
                    Manajemen Laporan
                </h2>

                <p class="mt-2 md:mt-3 text-base md:text-lg font-bold text-gray-700">
                    Validasi dan kelola seluruh laporan barang hilang & ditemukan.
                </p>

            </div>

        </div>

    </x-slot>

    <div class="py-6 md:py-10 bg-[#f6f6f6] min-h-screen overflow-x-hidden relative">

        <!-- ===================================================== -->
        <!-- FLOATING DECORATION -->
        <!-- ===================================================== -->

        <div class="absolute top-10 left-10 w-28 h-28 bg-pink-300 border-4 border-black rounded-3xl rotate-12 hidden xl:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute bottom-10 right-10 w-40 h-40 bg-blue-400 border-4 border-black rounded-full hidden xl:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute top-[35%] right-[6%] w-24 h-24 bg-yellow-300 border-4 border-black rounded-full hidden xl:block z-0 shadow-[5px_5px_0px_#000]"></div>

        <!-- ===================================================== -->
        <!-- CONTENT -->
        <!-- ===================================================== -->

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- ===================================================== -->
            <!-- ALERT -->
            <!-- ===================================================== -->

            @if (session('success'))

                <div class="mb-6 bg-lime-300 border-4 border-black rounded-2xl px-4 py-4 md:px-6 md:py-5 shadow-[6px_6px_0px_#000]">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-white border-4 border-black flex items-center justify-center font-black shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <span class="font-black text-base md:text-lg text-black">
                            {{ session('success') }}
                        </span>

                    </div>

                </div>

            @endif

            <!-- ===================================================== -->
            <!-- STATS -->
            <!-- ===================================================== -->

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">

                <!-- Pending -->
                <div class="bg-yellow-300 border-4 border-black rounded-[2rem] p-4 md:p-6 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]">

                    <div class="flex items-center justify-between mb-4 md:mb-5">

                        <div class="w-12 h-12 md:w-16 md:h-16 bg-white border-4 border-black rounded-2xl flex items-center justify-center shadow-[4px_4px_0px_#000]">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6l4 2"/>
                            </svg>
                        </div>

                        <div class="text-right">

                            <p class="text-xs md:text-sm font-black uppercase">
                                Pending
                            </p>

                            <h3 class="text-3xl md:text-5xl font-black tracking-tight">
                                {{ $total_pending }}
                            </h3>

                        </div>

                    </div>

                    <p class="font-bold text-gray-700 text-sm md:text-base">
                        Menunggu validasi admin.
                    </p>

                </div>

                <!-- Validasi -->
                <div class="bg-blue-400 border-4 border-black rounded-[2rem] p-4 md:p-6 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]">

                    <div class="flex items-center justify-between mb-4 md:mb-5">

                        <div class="w-12 h-12 md:w-16 md:h-16 bg-white border-4 border-black rounded-2xl flex items-center justify-center shadow-[4px_4px_0px_#000]">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4"/>
                            </svg>
                        </div>

                        <div class="text-right">

                            <p class="text-xs md:text-sm font-black uppercase">
                                Validasi
                            </p>

                            <h3 class="text-3xl md:text-5xl font-black tracking-tight">
                                {{ $total_validasi }}
                            </h3>

                        </div>

                    </div>

                    <p class="font-bold text-gray-700 text-sm md:text-base">
                        Sudah tampil ke publik.
                    </p>

                </div>

                <!-- Selesai -->
                <div class="bg-lime-300 border-4 border-black rounded-[2rem] p-4 md:p-6 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]">

                    <div class="flex items-center justify-between mb-4 md:mb-5">

                        <div class="w-12 h-12 md:w-16 md:h-16 bg-white border-4 border-black rounded-2xl flex items-center justify-center shadow-[4px_4px_0px_#000]">
                            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div class="text-right">

                            <p class="text-xs md:text-sm font-black uppercase">
                                Selesai
                            </p>

                            <h3 class="text-3xl md:text-5xl font-black tracking-tight">
                                {{ $total_selesai }}
                            </h3>

                        </div>

                    </div>

                    <p class="font-bold text-gray-700 text-sm md:text-base">
                        Laporan telah selesai.
                    </p>

                </div>

            </div>

            <!-- ===================================================== -->
            <!-- TABLE CARD -->
            <!-- ===================================================== -->

            <div id="laporan-section" class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                <!-- Header -->
                <div class="p-4 md:p-6 bg-pink-300 border-b-4 border-black">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 md:gap-5">

                        <div>

                            <h3 class="text-2xl md:text-3xl font-black tracking-tight">
                                Data Laporan
                            </h3>

                            <p class="font-bold text-gray-700 mt-1 md:mt-2 text-sm md:text-base">
                                Kelola seluruh laporan pengguna.
                            </p>

                        </div>

                        <!-- Filter + Search -->
                        <form method="GET"
                              action="{{ route('admin.dashboard') }}#laporan-section"
                              class="flex flex-wrap items-center gap-2 md:gap-3">

                            <label for="status"
                                   class="font-black text-black text-sm md:text-base whitespace-nowrap">
                                Filter:
                            </label>

                            <select
                                name="status"
                                id="status"
                                onchange="this.form.submit()"
                                class="px-3 py-2 md:px-4 md:py-3 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] focus:ring-0 focus:border-black appearance-none bg-no-repeat pr-8 md:pr-10 text-sm md:text-base"
                                style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2220%22 height=%2220%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%23000%22 stroke-width=%223%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><polyline points=%226 9 12 15 18 9%22/></svg>'); background-position: right 0.5rem center; background-size: 1.25rem;"
                            >
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>
                                    Semua
                                </option>

                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="validasi" {{ request('status') == 'validasi' ? 'selected' : '' }}>
                                    Validasi
                                </option>

                                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>

                            <!-- Pencarian -->
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari pelapor atau barang..."
                                class="px-3 py-2 md:px-4 md:py-3 bg-white border-4 border-black rounded-2xl font-bold shadow-[4px_4px_0px_#000] focus:ring-0 focus:border-black placeholder-gray-500 text-sm md:text-base w-full sm:w-auto"
                            >

                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2 md:px-5 md:py-3 bg-pink-400 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all duration-200 text-sm md:text-base"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="8" stroke-width="2.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-4.35-4.35"/>
                                </svg>
                                Cari
                            </button>

                        </form>

                    </div>

                </div>

                <!-- Table -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[800px] md:min-w-[1000px]">

                        <thead class="bg-black text-white">

                            <tr>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Pelapor
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Barang
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Jenis
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Tanggal
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Status
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Validasi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($laporans as $laporan)

                                <tr class="border-b-4 border-black hover:bg-gray-100 transition-all">

                                    <!-- Pelapor -->
                                    <td class="p-3 md:p-5">

                                        <div>

                                            <h4 class="text-base md:text-lg font-black text-black">
                                                {{ $laporan->user->nama }}
                                            </h4>

                                            <p class="text-xs md:text-sm font-bold text-gray-500 mt-1">
                                                {{ $laporan->kontak }}
                                            </p>

                                        </div>

                                    </td>

                                    <!-- Barang -->
                                    <td class="p-3 md:p-5">

                                        <div>

                                            <h4 class="text-base md:text-lg font-black">
                                                {{ $laporan->nama_barang }}
                                            </h4>

                                            <a href="{{ route('laporan.show', $laporan->id_laporan) }}"
                                               target="_blank"
                                               class="inline-flex mt-2 px-3 py-1.5 md:px-4 md:py-2 bg-blue-400 border-4 border-black rounded-xl font-black shadow-[3px_3px_0px_#000]
                                                      hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-xs md:text-sm">

                                                Detail

                                            </a>

                                        </div>

                                    </td>

                                    <!-- Jenis -->
                                    <td class="p-3 md:p-5">

                                        <span class="inline-flex px-2 py-1 md:px-4 md:py-2 border-4 border-black rounded-full text-xs md:text-sm font-black shadow-[3px_3px_0px_#000]
                                            {{ $laporan->jenis_laporan == 'hilang'
                                                ? 'bg-red-400 text-black'
                                                : 'bg-lime-300 text-black' }}">

                                            {{ ucfirst($laporan->jenis_laporan) }}

                                        </span>

                                    </td>

                                    <!-- Tanggal -->
                                    <td class="p-3 md:p-5">

                                        <div class="font-black text-black text-sm md:text-base">
                                            {{ $laporan->tanggal_upload->format('d M Y') }}
                                        </div>

                                        <div class="text-xs md:text-sm font-bold text-gray-500 mt-1">
                                            {{ $laporan->tanggal_upload->format('H:i') }}
                                        </div>

                                    </td>

                                    <!-- Status -->
                                    <td class="p-3 md:p-5">

                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-300',
                                                'validasi' => 'bg-blue-400',
                                                'selesai' => 'bg-lime-300',
                                            ];
                                        @endphp

                                        <span class="inline-flex px-2 py-1 md:px-4 md:py-2 border-4 border-black rounded-full text-xs md:text-sm font-black shadow-[3px_3px_0px_#000] {{ $statusColors[$laporan->status] }}">

                                            {{ ucfirst($laporan->status) }}

                                        </span>

                                    </td>

                                    <!-- Action -->
                                    <td class="p-3 md:p-5">

                                        <form action="{{ route('admin.laporan.update_status', $laporan->id_laporan) }}"
                                              method="POST"
                                              class="flex flex-col gap-2 md:gap-3">

                                            @csrf
                                            @method('PUT')

                                            <select
                                                name="status"
                                                class="w-full px-3 py-2 md:px-4 md:py-3 border-4 border-black rounded-2xl font-black bg-white shadow-[4px_4px_0px_#000] focus:ring-0 focus:border-black appearance-none bg-no-repeat pr-8 md:pr-10 text-sm md:text-base"
                                                style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2220%22 height=%2220%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%23000%22 stroke-width=%223%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><polyline points=%226 9 12 15 18 9%22/></svg>'); background-position: right 0.5rem center; background-size: 1.25rem;"
                                            >
                                                <option value="pending" {{ $laporan->status == 'pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>

                                                <option value="validasi" {{ $laporan->status == 'validasi' ? 'selected' : '' }}>
                                                    Validasi
                                                </option>

                                                <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>
                                                    Selesai
                                                </option>

                                            </select>

                                            <button
                                                type="submit"
                                                class="px-4 py-2 md:px-5 md:py-3 bg-yellow-300 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000]
                                                       hover:-translate-y-1 hover:translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all duration-200 text-sm md:text-base"
                                            >

                                                Update Status

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="p-8 md:p-16 text-center">

                                        <div class="max-w-md mx-auto">

                                            <div class="w-24 h-24 md:w-28 md:h-28 mx-auto mb-4 md:mb-6 bg-yellow-300 border-4 border-black rounded-3xl flex items-center justify-center shadow-[6px_6px_0px_#000]">
                                                <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2.5" stroke-dasharray="4 2"/>
                                                    <path d="M9 9h6" stroke-width="2.5" stroke-linecap="round"/>
                                                </svg>
                                            </div>

                                            <h3 class="text-2xl md:text-3xl font-black mb-2 md:mb-3">
                                                Tidak Ada Laporan
                                            </h3>

                                            <p class="font-bold text-gray-600 text-sm md:text-base">
                                                Belum ada data laporan ditemukan.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="p-4 md:p-6 border-t-4 border-black bg-white">

                    {{ $laporans->links() }}

                </div>

            </div>

        </div>

    </div>

</x-app-layout>