<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-pink-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-3 md:mb-4 text-sm md:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Superadmin Panel
                </div>

                <h2 class="text-3xl md:text-5xl font-black tracking-tight leading-none text-black">
                    Manajemen Pengguna
                </h2>

                <p class="mt-2 md:mt-3 text-base md:text-lg font-bold text-gray-700">
                    Kelola semua akun pengguna, admin, dan superadmin sistem.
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
        <!-- FLOATING ELEMENTS -->
        <!-- ===================================================== -->

        <div class="absolute top-12 left-10 w-28 h-28 bg-yellow-300 border-4 border-black rounded-3xl rotate-12 hidden lg:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute bottom-10 right-10 w-40 h-40 bg-blue-400 border-4 border-black rounded-full hidden lg:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute top-[38%] right-[6%] w-20 h-20 bg-pink-300 border-4 border-black rounded-full hidden xl:block z-0 shadow-[5px_5px_0px_#000]"></div>

        <div class="absolute bottom-[20%] left-[8%] w-24 h-24 bg-lime-300 border-4 border-black rounded-2xl rotate-6 hidden xl:block z-0 shadow-[5px_5px_0px_#000]"></div>

        <!-- ===================================================== -->
        <!-- CONTENT -->
        <!-- ===================================================== -->

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- SUCCESS ALERT -->
            @if (session('success'))

                <div class="mb-6 bg-lime-300 border-4 border-black rounded-2xl px-5 py-4 md:px-6 md:py-5 shadow-[6px_6px_0px_#000]">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-white border-4 border-black flex items-center justify-center shrink-0">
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

            <!-- ERROR ALERT -->
            @if (session('error'))

                <div class="mb-6 bg-red-400 border-4 border-black rounded-2xl px-5 py-4 md:px-6 md:py-5 shadow-[6px_6px_0px_#000]">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-white border-4 border-black flex items-center justify-center shrink-0">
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

            <div class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                <!-- HEADER -->
                <div class="p-4 md:p-6 border-b-4 border-black bg-blue-400">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>

                            <h3 class="text-2xl md:text-3xl font-black tracking-tight text-black">
                                Daftar Pengguna
                            </h3>

                            <p class="font-bold text-gray-800 mt-1 md:mt-2 text-sm md:text-base">
                                Semua akun yang terdaftar dalam sistem Lost & Found.
                            </p>

                        </div>

                        <div class="px-4 py-2 md:px-5 md:py-3 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] text-sm md:text-base">
                            {{ $users->total() }} Total User
                        </div>

                    </div>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[700px] md:min-w-[900px]">

                        <thead class="bg-black text-white">

                            <tr>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Pengguna
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    NIM / NIDN
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Email
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Role
                                </th>

                                <th class="p-3 md:p-5 text-left text-sm md:text-lg font-black">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($users as $user)

                                <tr class="border-b-4 border-black hover:bg-gray-100 transition-all">

                                    <!-- USER -->
                                    <td class="p-3 md:p-5">

                                        <div class="flex items-center gap-3 md:gap-4">

                                            <div class="w-12 h-12 md:w-16 md:h-16 bg-yellow-300 border-4 border-black rounded-2xl flex items-center justify-center text-lg md:text-xl font-black shadow-[4px_4px_0px_#000] shrink-0">

                                                {{ strtoupper(substr($user->nama, 0, 1)) }}

                                            </div>

                                            <div>

                                                <h4 class="text-lg md:text-xl font-black text-black">
                                                    {{ $user->nama }}
                                                </h4>

                                                <p class="text-xs md:text-sm font-bold text-gray-500 mt-1">
                                                    ID #{{ $user->id }}
                                                </p>

                                            </div>

                                        </div>

                                    </td>

                                    <!-- NIM -->
                                    <td class="p-3 md:p-5">

                                        <div class="inline-flex px-3 py-1.5 md:px-4 md:py-2 bg-gray-100 border-4 border-black rounded-2xl font-black shadow-[3px_3px_0px_#000] text-sm md:text-base">

                                            {{ $user->nim_nidn }}

                                        </div>

                                    </td>

                                    <!-- EMAIL -->
                                    <td class="p-3 md:p-5">

                                        <div class="font-bold text-gray-700 break-all text-sm md:text-base">
                                            {{ $user->email }}
                                        </div>

                                    </td>

                                    <!-- ROLE -->
                                    <td class="p-3 md:p-5">

                                        @php
                                            $roleColors = [
                                                'user' => 'bg-lime-300',
                                                'admin' => 'bg-blue-400',
                                                'superadmin' => 'bg-red-400',
                                            ];
                                        @endphp

                                        <span class="inline-flex px-3 py-1 md:px-4 md:py-2 border-4 border-black rounded-full text-xs md:text-sm font-black shadow-[3px_3px_0px_#000] {{ $roleColors[$user->role] }}">

                                            {{ strtoupper($user->role) }}

                                        </span>

                                    </td>

                                    <!-- ACTION -->
                                    <td class="p-3 md:p-5">

                                        <div class="flex flex-wrap gap-2 md:gap-3">

                                            <!-- EDIT -->
                                            <a href="{{ route('superadmin.users.edit', $user->id) }}"
                                               class="px-3 py-2 md:px-4 md:py-2 bg-yellow-300 border-4 border-black rounded-xl font-black shadow-[3px_3px_0px_#000]
                                                      hover:-translate-y-1 hover:translate-x-1
                                                      transition-all duration-200 text-sm md:text-base">

                                                Edit

                                            </a>

                                            <!-- DELETE -->
                                            @if($user->id !== auth()->id())

                                                <form action="{{ route('superadmin.users.destroy', $user->id) }}"
                                                      method="POST"
                                                      x-data="{ openDeleteModal: false }"
                                                      class="inline">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="button"
                                                        @click="openDeleteModal = true"
                                                        class="px-3 py-2 md:px-4 md:py-2 bg-red-400 border-4 border-black rounded-xl font-black shadow-[3px_3px_0px_#000]
                                                               hover:-translate-y-1 hover:translate-x-1
                                                               transition-all duration-200 text-sm md:text-base">

                                                        Hapus

                                                    </button>

                                                    <!-- MODAL -->
                                                    <div
                                                        x-show="openDeleteModal"
                                                        x-transition.opacity
                                                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 px-4"
                                                        style="display: none;"
                                                    >

                                                        <div
                                                            x-show="openDeleteModal"
                                                            x-transition
                                                            class="w-full max-w-md bg-white border-4 border-black rounded-[2rem] p-6 md:p-8 shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]"
                                                        >

                                                            <div class="w-20 h-20 md:w-24 md:h-24 mx-auto mb-4 md:mb-6 bg-red-400 border-4 border-black rounded-3xl flex items-center justify-center shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000]">
                                                                <svg class="w-10 h-10 md:w-12 md:h-12 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                                </svg>
                                                            </div>

                                                            <h3 class="text-2xl md:text-3xl font-black text-center mb-3 md:mb-4">
                                                                Hapus Pengguna?
                                                            </h3>

                                                            <p class="text-center font-bold text-gray-700 mb-6 md:mb-8 text-sm md:text-base">
                                                                Pengguna
                                                                <span class="text-black font-black">
                                                                    {{ $user->nama }}
                                                                </span>
                                                                akan dihapus permanen.
                                                            </p>

                                                            <div class="flex flex-col sm:flex-row gap-3 md:gap-4">

                                                                <button
                                                                    type="button"
                                                                    @click="openDeleteModal = false"
                                                                    class="flex-1 py-3 md:py-4 bg-gray-200 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000]
                                                                           hover:-translate-y-1 hover:translate-x-1
                                                                           transition-all duration-200 text-sm md:text-base"
                                                                >
                                                                    Batal
                                                                </button>

                                                                <button
                                                                    type="submit"
                                                                    class="flex-1 py-3 md:py-4 bg-red-400 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000]
                                                                           hover:-translate-y-1 hover:translate-x-1
                                                                           active:translate-y-1 active:translate-x-1 active:shadow-none
                                                                           transition-all duration-200 text-sm md:text-base"
                                                                >
                                                                    Ya, Hapus
                                                                </button>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="p-8 md:p-16 text-center">

                                        <div class="max-w-md mx-auto">

                                            <div class="w-24 h-24 md:w-28 md:h-28 mx-auto mb-4 md:mb-6 bg-yellow-300 border-4 border-black rounded-3xl flex items-center justify-center shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]">
                                                <svg class="w-12 h-12 md:w-14 md:h-14 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                            </div>

                                            <h3 class="text-2xl md:text-3xl font-black mb-2 md:mb-3">
                                                Belum Ada Pengguna
                                            </h3>

                                            <p class="font-bold text-gray-600 mb-5 md:mb-6 text-sm md:text-base">
                                                Tidak ada data pengguna ditemukan.
                                            </p>

                                            <a href="{{ route('superadmin.users.create') }}"
                                               class="inline-flex items-center gap-2 px-5 py-3 md:px-6 md:py-4 bg-pink-300 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000]
                                                      hover:-translate-y-1 hover:translate-x-1
                                                      transition-all duration-200 text-sm md:text-base">

                                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 5v14m-7-7h14"/>
                                                </svg>
                                                Tambah Pengguna

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="p-4 md:p-6 border-t-4 border-black bg-white">

                    {{ $users->links() }}

                </div>

            </div>

        </div>

    </div>

</x-app-layout>