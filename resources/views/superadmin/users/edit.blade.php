<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-yellow-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-3 md:mb-4 text-sm md:text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit User
                </div>

                <h2 class="text-3xl md:text-5xl font-black tracking-tight leading-none text-black">
                    Edit Pengguna
                </h2>

                <p class="mt-2 md:mt-3 text-base md:text-lg font-bold text-gray-700">
                    Perbarui informasi akun untuk
                    <span class="text-black">{{ $user->nama }}</span>.
                </p>

            </div>

            <a href="{{ route('superadmin.users.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 md:px-6 md:py-4 bg-white border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]
                      hover:-translate-y-1 hover:translate-x-1
                      active:translate-y-1 active:translate-x-1 active:shadow-none
                      transition-all duration-200">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali

            </a>

        </div>

    </x-slot>

    <div class="py-6 md:py-10 bg-[#f6f6f6] min-h-screen overflow-x-hidden relative">

        <!-- ===================================================== -->
        <!-- FLOATING ELEMENTS -->
        <!-- ===================================================== -->

        <div class="absolute top-10 left-10 w-28 h-28 bg-pink-300 border-4 border-black rounded-3xl rotate-12 hidden lg:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute bottom-10 right-10 w-40 h-40 bg-blue-400 border-4 border-black rounded-full hidden lg:block z-0 shadow-[6px_6px_0px_#000]"></div>

        <div class="absolute top-[40%] left-[6%] w-20 h-20 bg-yellow-300 border-4 border-black rounded-full hidden xl:block z-0 shadow-[5px_5px_0px_#000]"></div>

        <div class="absolute top-[15%] right-[8%] w-24 h-24 bg-lime-300 border-4 border-black rounded-2xl rotate-6 hidden xl:block z-0 shadow-[5px_5px_0px_#000]"></div>

        <!-- ===================================================== -->
        <!-- CONTENT -->
        <!-- ===================================================== -->

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <div class="bg-white border-4 border-black rounded-[2rem] overflow-hidden shadow-[8px_8px_0px_#000] md:shadow-[10px_10px_0px_#000]">

                <!-- HEADER -->
                <div class="p-5 md:p-8 border-b-4 border-black bg-blue-400">

                    <div class="flex items-center gap-4 md:gap-5">

                        <div class="w-20 h-20 md:w-24 md:h-24 bg-yellow-300 border-4 border-black rounded-3xl flex items-center justify-center text-3xl md:text-4xl font-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000] shrink-0">

                            {{ strtoupper(substr($user->nama, 0, 1)) }}

                        </div>

                        <div>

                            <h3 class="text-3xl md:text-4xl font-black tracking-tight text-black">
                                {{ $user->nama }}
                            </h3>

                            <p class="mt-1 md:mt-2 font-bold text-gray-800 text-sm md:text-base">
                                Edit data akun pengguna sistem Lost & Found.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- FORM -->
                <div class="p-5 md:p-8 lg:p-10">

                    <form action="{{ route('superadmin.users.update', $user->id) }}"
                          method="POST"
                          class="space-y-6 md:space-y-8">

                        @csrf
                        @method('PUT')

                        <!-- ===================================================== -->
                        <!-- INFORMASI USER -->
                        <!-- ===================================================== -->

                        <div>

                            <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-pink-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-5 md:mb-6 text-sm md:text-base">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Informasi Pengguna
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">

                                <!-- Nama -->
                                <div class="md:col-span-2">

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
                                        :value="old('nama', $user->nama)"
                                        required
                                        autofocus
                                        placeholder="Masukkan nama lengkap"
                                    />

                                    <x-input-error
                                        :messages="$errors->get('nama')"
                                        class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                    />

                                </div>

                                <!-- NIM -->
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
                                        :value="old('nim_nidn', $user->nim_nidn)"
                                        required
                                        placeholder="Masukkan NIM / NIDN"
                                    />

                                    <x-input-error
                                        :messages="$errors->get('nim_nidn')"
                                        class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                    />

                                </div>

                                <!-- Telepon -->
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
                                        :value="old('nomor_telepon', $user->nomor_telepon)"
                                        placeholder="Masukkan nomor telepon"
                                    />

                                    <x-input-error
                                        :messages="$errors->get('nomor_telepon')"
                                        class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                    />

                                </div>

                                <!-- Email -->
                                <div class="md:col-span-2">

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
                                        :value="old('email', $user->email)"
                                        required
                                        placeholder="Masukkan email"
                                    />

                                    <x-input-error
                                        :messages="$errors->get('email')"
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
                                        {{ auth()->id() === $user->id ? 'disabled' : '' }}
                                    >

                                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>
                                            User (Mahasiswa / Umum)
                                        </option>

                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                            Admin
                                        </option>

                                        <option value="superadmin" {{ old('role', $user->role) == 'superadmin' ? 'selected' : '' }}>
                                            Superadmin
                                        </option>

                                    </select>

                                    @if(auth()->id() === $user->id)

                                        <input type="hidden" name="role" value="{{ $user->role }}">

                                        <div class="mt-4 bg-yellow-300 border-4 border-black rounded-2xl px-4 py-3 md:px-5 md:py-4 shadow-[4px_4px_0px_#000]">

                                            <p class="font-black text-black text-sm md:text-base inline-flex items-center gap-2">
                                                <svg class="w-5 h-5 md:w-6 md:h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                                </svg>
                                                Anda tidak dapat mengubah role akun Anda sendiri.
                                            </p>

                                        </div>

                                    @endif

                                    <x-input-error
                                        :messages="$errors->get('role')"
                                        class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                    />

                                </div>

                            </div>

                        </div>

                        <!-- ===================================================== -->
                        <!-- PASSWORD -->
                        <!-- ===================================================== -->

                        <div class="border-t-4 border-dashed border-black pt-6 md:pt-8">

                            <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-lime-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-5 md:mb-6 text-sm md:text-base">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="11" width="18" height="11" rx="2" stroke-width="2.5"/>
                                    <path d="M7 11V7a5 5 0 0110 0v4" stroke-width="2.5"/>
                                </svg>
                                Password
                            </div>

                            <div class="bg-yellow-300 border-4 border-black rounded-2xl px-4 py-3 md:px-5 md:py-4 shadow-[4px_4px_0px_#000] mb-5 md:mb-6">

                                <p class="font-black text-black text-sm md:text-base">
                                    Biarkan password kosong jika tidak ingin mengubah password pengguna.
                                </p>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">

                                <!-- Password -->
                                <div>

                                    <x-input-label
                                        for="password"
                                        value="Password Baru"
                                        class="font-black text-base md:text-lg mb-2 md:mb-3"
                                    />

                                    <x-text-input
                                        id="password"
                                        class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-5 md:py-4 text-base md:text-lg font-bold focus:ring-0 focus:border-black"
                                        type="password"
                                        name="password"
                                        placeholder="Masukkan password baru"
                                    />

                                    <x-input-error
                                        :messages="$errors->get('password')"
                                        class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                    />

                                </div>

                                <!-- Confirmation -->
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
                                        placeholder="Konfirmasi password baru"
                                    />

                                    <x-input-error
                                        :messages="$errors->get('password_confirmation')"
                                        class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                    />

                                </div>

                            </div>

                        </div>

                        <!-- ===================================================== -->
                        <!-- BUTTON -->
                        <!-- ===================================================== -->

                        <div class="flex flex-col sm:flex-row gap-4 pt-4">

                            <a href="{{ route('superadmin.users.index') }}"
                               class="flex-1 inline-flex items-center justify-center px-5 py-3 md:px-6 md:py-5 bg-white border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000]
                                      hover:-translate-y-1 hover:translate-x-1
                                      transition-all duration-200">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 md:px-6 md:py-5 bg-pink-300 border-4 border-black rounded-2xl text-base md:text-lg font-black shadow-[5px_5px_0px_#000] md:shadow-[6px_6px_0px_#000]
                                       hover:-translate-y-1 hover:translate-x-1
                                       active:translate-y-1 active:translate-x-1 active:shadow-none
                                       transition-all duration-200"
                            >

                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Update Pengguna

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>