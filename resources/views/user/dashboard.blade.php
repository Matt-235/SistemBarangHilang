<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <div class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2.5"/>
                        <path d="M3 9h18M9 21V9" stroke-width="2.5"/>
                    </svg>
                    User Dashboard
                </div>

                <h2 class="text-3xl md:text-5xl font-black tracking-tight leading-none text-black">
                    Laporan Saya
                </h2>

                <p class="mt-3 text-base md:text-lg font-bold text-gray-700">
                    Kelola laporan barang hilang dan ditemukan dengan mudah.
                </p>

            </div>

            <a href="{{ route('user.laporan.create') }}"
               class="inline-flex items-center justify-center px-6 py-4 bg-pink-300 border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all duration-200">

                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 5v14m-7-7h14"/>
                </svg>
                Buat Laporan

            </a>

        </div>

    </x-slot>

    <div class="py-6 md:py-10 bg-[#f6f6f6] min-h-screen overflow-x-hidden relative">

        <!-- ===================================================== -->
        <!-- FLOATING DECORATION -->
        <!-- ===================================================== -->

        <div class="absolute top-10 left-10 w-28 h-28 bg-pink-300 border-4 border-black rounded-3xl rotate-12 hidden lg:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute bottom-10 right-10 w-40 h-40 bg-blue-400 border-4 border-black rounded-full hidden lg:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute top-[40%] left-[5%] w-20 h-20 bg-yellow-300 border-4 border-black rounded-full hidden xl:block z-0 shadow-[5px_5px_0px_#000]"></div>

        <div class="absolute top-[15%] right-[8%] w-24 h-24 bg-lime-300 border-4 border-black rounded-2xl rotate-6 hidden xl:block z-0 shadow-[5px_5px_0px_#000]"></div>

        <!-- ===================================================== -->
        <!-- CONTENT -->
        <!-- ===================================================== -->

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Success Alert -->
            @if (session('success'))

                <div class="mb-6 bg-lime-300 border-4 border-black rounded-2xl px-5 py-4 md:px-6 md:py-5 shadow-[6px_6px_0px_#000]">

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

            <!-- Error Alert -->
            @if (session('error'))

                <div class="mb-6 bg-red-400 border-4 border-black rounded-2xl px-5 py-4 md:px-6 md:py-5 shadow-[6px_6px_0px_#000]">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-white border-4 border-black flex items-center justify-center font-black shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>

                        <span class="font-black text-base md:text-lg text-black">
                            {{ session('error') }}
                        </span>

                    </div>

                </div>

            @endif

            <!-- ===================================================== -->
            <!-- TABLE CARD -->
            <!-- ===================================================== -->

            <div class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[10px_10px_0px_#000]">

                <!-- Table Header -->
                <div class="p-5 md:p-6 border-b-4 border-black bg-yellow-300">

                    <div class="flex items-center justify-between flex-wrap gap-4">

                        <div>

                            <h3 class="text-2xl md:text-3xl font-black tracking-tight">
                                Daftar Laporan
                            </h3>

                            <p class="font-bold text-gray-700 mt-2 text-sm md:text-base">
                                Semua laporan yang telah Anda buat.
                            </p>

                        </div>

                        <div class="px-4 py-2 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] text-sm md:text-base">
                            {{ $laporans->total() }} Total
                        </div>

                    </div>

                </div>

                <!-- Table -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[700px] md:min-w-[900px]">

                        <thead class="bg-black text-white">

                            <tr>

                                <th class="p-3 md:p-5 text-left text-base md:text-lg font-black">
                                    Foto
                                </th>

                                <th class="p-3 md:p-5 text-left text-base md:text-lg font-black">
                                    Nama Barang
                                </th>

                                <th class="p-3 md:p-5 text-left text-base md:text-lg font-black">
                                    Jenis
                                </th>

                                <th class="p-3 md:p-5 text-left text-base md:text-lg font-black">
                                    Status
                                </th>

                                <th class="p-3 md:p-5 text-left text-base md:text-lg font-black">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($laporans as $laporan)

                                <tr class="border-b-4 border-black hover:bg-gray-100 transition-all">

                                    <!-- Foto -->
                                    <td class="p-3 md:p-5">

                                        @if($laporan->foto)

                                            <img
                                                src="{{ asset('storage/'.$laporan->foto) }}"
                                                alt="foto"
                                                class="w-16 h-16 md:w-20 md:h-20 object-cover rounded-2xl border-4 border-black shadow-[4px_4px_0px_#000]"
                                            >

                                        @else

                                            <div class="w-16 h-16 md:w-20 md:h-20 bg-gray-200 border-4 border-black rounded-2xl flex items-center justify-center text-xs font-black shadow-[4px_4px_0px_#000]">

                                                <svg class="w-6 h-6 md:w-8 md:h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2"/>
                                                    <circle cx="8.5" cy="8.5" r="1.5" fill="currentColor"/>
                                                    <path d="M21 15l-5-5L5 21" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>

                                            </div>

                                        @endif

                                    </td>

                                    <!-- Nama -->
                                    <td class="p-3 md:p-5">

                                        <div>

                                            <h4 class="text-lg md:text-xl font-black text-black">
                                                {{ $laporan->nama_barang }}
                                            </h4>

                                            <p class="text-xs md:text-sm font-bold text-gray-500 mt-1">
                                                ID #{{ $laporan->id_laporan }}
                                            </p>

                                        </div>

                                    </td>

                                    <!-- Jenis -->
                                    <td class="p-3 md:p-5">

                                        <span class="inline-flex px-3 py-1.5 md:px-4 md:py-2 border-4 border-black rounded-full text-xs md:text-sm font-black shadow-[3px_3px_0px_#000]
                                            {{ $laporan->jenis_laporan == 'hilang'
                                                ? 'bg-red-400 text-black'
                                                : 'bg-lime-300 text-black' }}">

                                            {{ ucfirst($laporan->jenis_laporan) }}

                                        </span>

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

                                        <span class="inline-flex px-3 py-1.5 md:px-4 md:py-2 border-4 border-black rounded-full text-xs md:text-sm font-black shadow-[3px_3px_0px_#000] {{ $statusColors[$laporan->status] }}">

                                            {{ ucfirst($laporan->status) }}

                                        </span>

                                    </td>

                                    <!-- Action -->
                                    <td class="p-3 md:p-5">

                                        <div class="flex flex-wrap gap-2 md:gap-3">

                                            <!-- Detail -->
                                            <a href="{{ route('laporan.show', $laporan->id_laporan) }}"
                                               class="px-3 py-2 md:px-4 md:py-2 bg-blue-400 border-4 border-black rounded-xl text-sm md:text-base font-black shadow-[3px_3px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                                                Detail

                                            </a>

                                            @if($laporan->status === 'pending')

                                                <!-- Edit -->
                                                <a href="{{ route('user.laporan.edit', $laporan->id_laporan) }}"
                                                   class="px-3 py-2 md:px-4 md:py-2 bg-yellow-300 border-4 border-black rounded-xl text-sm md:text-base font-black shadow-[3px_3px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                                                    Edit

                                                </a>

                                                <!-- Delete -->
                                                <div x-data="{ openDelete: false }">

                                                    <!-- Trigger -->
                                                    <button
                                                        @click="openDelete = true"
                                                        type="button"
                                                        class="px-3 py-2 md:px-4 md:py-2 bg-red-400 border-4 border-black rounded-xl text-sm md:text-base font-black shadow-[3px_3px_0px_#000]
                                                               hover:-translate-y-1 hover:translate-x-1 transition-all duration-200"
                                                    >
                                                        Hapus
                                                    </button>

                                                    <!-- Modal -->
                                                    <div
                                                        x-show="openDelete"
                                                        x-transition.opacity
                                                        class="fixed inset-0 z-50 flex items-center justify-center px-4"
                                                        style="display: none;"
                                                    >

                                                        <!-- Overlay -->
                                                        <div
                                                            @click="openDelete = false"
                                                            class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                                                        ></div>

                                                        <!-- Card -->
                                                        <div
                                                            x-show="openDelete"
                                                            x-transition:enter="transition ease-out duration-300"
                                                            x-transition:enter-start="opacity-0 scale-75 rotate-[-3deg]"
                                                            x-transition:enter-end="opacity-100 scale-100 rotate-0"
                                                            x-transition:leave="transition ease-in duration-200"
                                                            x-transition:leave-start="opacity-100 scale-100"
                                                            x-transition:leave-end="opacity-0 scale-75"
                                                            class="relative bg-white border-4 border-black rounded-[2rem] p-6 md:p-8 max-w-md w-full shadow-[10px_10px_0px_#000]"
                                                        >

                                                            <!-- Icon -->
                                                            <div class="w-20 h-20 md:w-24 md:h-24 mx-auto mb-6 bg-red-400 border-4 border-black rounded-full flex items-center justify-center shadow-[5px_5px_0px_#000]">
                                                                <svg class="w-10 h-10 md:w-12 md:h-12 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                                </svg>
                                                            </div>

                                                            <!-- Title -->
                                                            <h2 class="text-3xl md:text-4xl font-black text-center tracking-tight mb-4">
                                                                Hapus Laporan?
                                                            </h2>

                                                            <!-- Description -->
                                                            <p class="text-center text-base md:text-lg font-bold text-gray-700 leading-relaxed mb-8">
                                                                Laporan
                                                                <span class="font-black">
                                                                    "{{ $laporan->nama_barang }}"
                                                                </span>
                                                                akan dihapus permanen.
                                                            </p>

                                                            <!-- Actions -->
                                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                                                <!-- Cancel -->
                                                                <button
                                                                    @click="openDelete = false"
                                                                    type="button"
                                                                    class="py-3 md:py-4 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000]
                                                                           hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base"
                                                                >
                                                                    Batal
                                                                </button>

                                                                <!-- Submit -->
                                                                <form
                                                                    action="{{ route('user.laporan.destroy', $laporan->id_laporan) }}"
                                                                    method="POST"
                                                                >
                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <button
                                                                        type="submit"
                                                                        class="w-full py-3 md:py-4 bg-red-400 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000]
                                                                               hover:-translate-y-1 hover:translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all duration-200 text-sm md:text-base"
                                                                    >
                                                                        Ya, Hapus
                                                                    </button>

                                                                </form>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="p-8 md:p-16 text-center">

                                        <div class="max-w-md mx-auto">

                                            <div class="w-24 h-24 md:w-28 md:h-28 mx-auto mb-6 bg-yellow-300 border-4 border-black rounded-3xl flex items-center justify-center shadow-[6px_6px_0px_#000]">
                                                <svg class="w-12 h-12 md:w-14 md:h-14 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2.5"/>
                                                    <path d="M3 9h18M9 21V9" stroke-width="2.5"/>
                                                </svg>
                                            </div>

                                            <h3 class="text-2xl md:text-3xl font-black mb-3">
                                                Belum Ada Laporan
                                            </h3>

                                            <p class="font-bold text-gray-600 mb-6 text-sm md:text-base">
                                                Anda belum membuat laporan apapun.
                                            </p>

                                            <a href="{{ route('user.laporan.create') }}"
                                               class="inline-flex items-center px-6 py-4 bg-pink-300 border-4 border-black rounded-2xl font-black shadow-[5px_5px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 5v14m-7-7h14"/>
                                                </svg>
                                                Buat Laporan

                                            </a>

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