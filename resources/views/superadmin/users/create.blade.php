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
                    Tambah Pengguna
                </h2>

                <p class="mt-2 md:mt-3 text-base md:text-lg font-bold text-gray-700">
                    Tambahkan user, admin, atau superadmin baru ke sistem.
                </p>

            </div>

            <a href="{{ route('superadmin.users.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 md:px-6 md:py-4 bg-yellow-300 border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali

            </a>

        </div>

    </x-slot>

    <div class="py-6 md:py-10 bg-[#f6f6f6] min-h-screen overflow-x-hidden relative">

        <!-- ===================================================== -->
        <!-- DECORATION -->
        <!-- ===================================================== -->

        <div class="absolute top-10 left-10 w-28 h-28 bg-yellow-300 border-4 border-black rounded-3xl rotate-12 hidden lg:block shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute top-[30%] right-10 w-40 h-40 bg-blue-400 border-4 border-black rounded-full hidden lg:block shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute bottom-10 left-[15%] w-24 h-24 bg-pink-300 border-4 border-black rounded-full hidden xl:block shadow-[5px_5px_0px_#000]"></div>

        <div class="absolute bottom-20 right-[15%] w-20 h-20 bg-lime-300 border-4 border-black rounded-2xl rotate-12 hidden xl:block shadow-[5px_5px_0px_#000]"></div>

        <!-- ===================================================== -->
        <!-- CONTENT -->
        <!-- ===================================================== -->

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <div class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_#000] md:shadow-[12px_12px_0px_#000]">

                <!-- HEADER -->
                <div class="bg-blue-400 border-b-4 border-black p-5 md:p-8">

                    <div class="flex flex-col sm:flex-row items-center gap-4 md:gap-6">

                        <div class="w-20 h-20 md:w-24 md:h-24 bg-white border-4 border-black rounded-3xl flex items-center justify-center shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000] shrink-0">
                            <svg class="w-10 h-10 md:w-12 md:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>

                        <div>

                            <h3 class="text-3xl md:text-5xl font-black tracking-tight leading-none mb-2 md:mb-3">
                                Create New User
                            </h3>

                            <p class="text-base md:text-lg font-bold text-black/80">
                                Isi seluruh data pengguna dengan benar.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- FORM -->
                <div class="p-5 md:p-8 lg:p-10">

                    <form action="{{ route('superadmin.users.store') }}"
                          method="POST"
                          class="space-y-6 md:space-y-8">

                        @csrf

                        <!-- ===================================================== -->
                        <!-- GRID -->
                        <!-- ===================================================== -->

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-8">

                            <!-- Nama -->
                            <div>

                                <x-input-label
                                    for="nama"
                                    value="Nama Lengkap"
                                    class="font-black text-base md:text-lg mb-2 md:mb-3"
                                />

                                <x-text-input
                                    id="nama"
                                    class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-bold focus:ring-0 focus:border-black"
                                    type="text"
                                    name="nama"
                                    :value="old('nama')"
                                    required
                                    autofocus
                                    placeholder="Masukkan nama lengkap"
                                />

                                <x-input-error
                                    :messages="$errors->get('nama')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                            <!-- NIM/NIDN -->
                            <div>

                                <x-input-label
                                    for="nim_nidn"
                                    value="NIM / NIDN"
                                    class="font-black text-base md:text-lg mb-2 md:mb-3"
                                />

                                <x-text-input
                                    id="nim_nidn"
                                    class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-bold focus:ring-0 focus:border-black"
                                    type="text"
                                    name="nim_nidn"
                                    :value="old('nim_nidn')"
                                    required
                                    placeholder="Masukkan NIM / NIDN"
                                />

                                <x-input-error
                                    :messages="$errors->get('nim_nidn')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                            <!-- Email -->
                            <div>

                                <x-input-label
                                    for="email"
                                    value="Email"
                                    class="font-black text-base md:text-lg mb-2 md:mb-3"
                                />

                                <x-text-input
                                    id="email"
                                    class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-bold focus:ring-0 focus:border-black"
                                    type="email"
                                    name="email"
                                    :value="old('email')"
                                    required
                                    placeholder="Masukkan email"
                                />

                                <x-input-error
                                    :messages="$errors->get('email')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                            <!-- Nomor Telepon -->
                            <div>

                                <x-input-label
                                    for="nomor_telepon"
                                    value="Nomor Telepon"
                                    class="font-black text-base md:text-lg mb-2 md:mb-3"
                                />

                                <x-text-input
                                    id="nomor_telepon"
                                    class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-bold focus:ring-0 focus:border-black"
                                    type="text"
                                    name="nomor_telepon"
                                    :value="old('nomor_telepon')"
                                    placeholder="Masukkan nomor telepon"
                                />

                                <x-input-error
                                    :messages="$errors->get('nomor_telepon')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                            <!-- Role -->
                            <div class="md:col-span-2">

                                <x-input-label
                                    for="role"
                                    value="Role Akses"
                                    class="font-black text-base md:text-lg mb-2 md:mb-3"
                                />

                                <select
                                    id="role"
                                    name="role"
                                    class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-black focus:ring-0 focus:border-black"
                                    required
                                >

                                    <option value="">
                                        Pilih Role
                                    </option>

                                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>
                                        User (Mahasiswa / Umum)
                                    </option>

                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>

                                    <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>
                                        Superadmin
                                    </option>

                                </select>

                                <x-input-error
                                    :messages="$errors->get('role')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                            <!-- Password -->
                            <div>

                                <x-input-label
                                    for="password"
                                    value="Password"
                                    class="font-black text-base md:text-lg mb-2 md:mb-3"
                                />

                                <x-text-input
                                    id="password"
                                    class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-bold focus:ring-0 focus:border-black"
                                    type="password"
                                    name="password"
                                    required
                                    placeholder="Masukkan password"
                                />

                                <x-input-error
                                    :messages="$errors->get('password')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                            <!-- Konfirmasi Password -->
                            <div>

                                <x-input-label
                                    for="password_confirmation"
                                    value="Konfirmasi Password"
                                    class="font-black text-base md:text-lg mb-2 md:mb-3"
                                />

                                <x-text-input
                                    id="password_confirmation"
                                    class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-bold focus:ring-0 focus:border-black"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    placeholder="Konfirmasi password"
                                />

                                <x-input-error
                                    :messages="$errors->get('password_confirmation')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                        </div>

                        <!-- ===================================================== -->
                        <!-- BUTTON -->
                        <!-- ===================================================== -->

                        <div class="pt-6 md:pt-8 border-t-4 border-dashed border-black flex flex-col sm:flex-row items-center justify-end gap-4">

                            <!-- Cancel -->
                            <a href="{{ route('superadmin.users.index') }}"
                               class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 md:px-8 md:py-5 bg-white border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                                Batal

                            </a>

                            <!-- Submit -->
                            <button
                                type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3 md:px-10 md:py-5 bg-pink-300 border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all duration-200">

                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Simpan Pengguna

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>