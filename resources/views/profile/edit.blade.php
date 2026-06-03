<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h2 class="text-2xl md:text-3xl font-black tracking-tight inline-flex items-center gap-2">
                    <svg class="w-7 h-7 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile Saya
                </h2>
                <p class="font-bold text-gray-600 mt-1 text-sm md:text-base">
                    Kelola informasi akun & keamanan Anda
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 md:py-10 bg-[#f6f6f6] min-h-screen">

        <div class="max-w-7xl mx-auto px-4 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">

                <!-- ===================================================== -->
                <!-- SIDEBAR -->
                <!-- ===================================================== -->
                <div>

                    <div class="bg-yellow-300 border-4 border-black rounded-[2rem] p-5 md:p-8 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000] lg:sticky lg:top-28">

                        <div class="text-center">

                            <div class="w-24 h-24 md:w-28 md:h-28 mx-auto rounded-full border-4 border-black bg-pink-300 flex items-center justify-center text-3xl md:text-4xl font-black shadow-[4px_4px_0px_#000]">
                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                            </div>

                            <h3 class="text-xl md:text-2xl font-black mt-4">
                                {{ Auth::user()->nama }}
                            </h3>

                            <p class="font-bold text-gray-700 text-sm md:text-base break-all">
                                {{ Auth::user()->email }}
                            </p>

                            <span class="inline-block mt-4 px-4 py-2 bg-white border-4 border-black rounded-2xl font-black text-sm shadow-[4px_4px_0px_#000] capitalize">
                                {{ Auth::user()->role }}
                            </span>

                        </div>

                        <div class="mt-6 md:mt-8 space-y-3 md:space-y-4">

                            <div class="bg-white border-4 border-black rounded-2xl p-3 md:p-4 shadow-[4px_4px_0px_#000]">

                                <p class="text-xs md:text-sm font-black text-gray-500 mb-1">
                                    NIM / NIDN
                                </p>

                                <p class="font-black text-base md:text-lg">
                                    {{ Auth::user()->nim_nidn }}
                                </p>

                            </div>

                            <div class="bg-white border-4 border-black rounded-2xl p-3 md:p-4 shadow-[4px_4px_0px_#000]">

                                <p class="text-xs md:text-sm font-black text-gray-500 mb-1">
                                    Nomor Telepon
                                </p>

                                <p class="font-black text-base md:text-lg">
                                    {{ Auth::user()->nomor_telepon ?? '-' }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ===================================================== -->
                <!-- CONTENT -->
                <!-- ===================================================== -->
                <div class="lg:col-span-2 space-y-6 md:space-y-8">

                    <!-- ===================================================== -->
                    <!-- UPDATE PROFILE -->
                    <!-- ===================================================== -->
                    <div class="bg-white border-4 border-black rounded-[2rem] p-5 md:p-8 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]">

                        <h3 class="text-2xl md:text-3xl font-black mb-6 inline-flex items-center gap-2">
                            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            Informasi Profile
                        </h3>

                        @if (session('status') === 'profile-updated')
                            <div class="mb-6 bg-lime-300 border-4 border-black p-3 md:p-4 rounded-2xl font-black shadow-[4px_4px_0px_#000] flex items-center gap-2">
                                <svg class="w-5 h-5 md:w-6 md:h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-sm md:text-base">Profile berhasil diperbarui</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5 md:space-y-6">

                            @csrf
                            @method('PATCH')

                            <!-- NAMA -->
                            <div>
                                <label class="block text-lg font-black mb-2 md:mb-3">Nama Lengkap</label>
                                <input name="nama"
                                       value="{{ old('nama', $user->nama) }}"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 md:px-5 md:py-4 font-bold text-sm md:text-base">
                                @error('nama')
                                    <p class="text-red-600 font-bold mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- NIM -->
                            <div>
                                <label class="block text-lg font-black mb-2 md:mb-3">NIM / NIDN</label>
                                <input name="nim_nidn"
                                       value="{{ old('nim_nidn', $user->nim_nidn) }}"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 md:px-5 md:py-4 font-bold text-sm md:text-base">
                                @error('nim_nidn')
                                    <p class="text-red-600 font-bold mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- EMAIL -->
                            <div>
                                <label class="block text-lg font-black mb-2 md:mb-3">Email</label>
                                <input name="email"
                                       type="email"
                                       value="{{ old('email', $user->email) }}"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 md:px-5 md:py-4 font-bold text-sm md:text-base">
                                @error('email')
                                    <p class="text-red-600 font-bold mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- TELEPON -->
                            <div>
                                <label class="block text-lg font-black mb-2 md:mb-3">Nomor Telepon</label>
                                <input name="nomor_telepon"
                                       value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 md:px-5 md:py-4 font-bold text-sm md:text-base">
                                @error('nomor_telepon')
                                    <p class="text-red-600 font-bold mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            <button class="px-6 py-3 md:px-8 md:py-4 bg-blue-400 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition text-sm md:text-base">
                                Simpan Perubahan
                            </button>

                        </form>

                    </div>

                    <!-- ===================================================== -->
                    <!-- PASSWORD -->
                    <!-- ===================================================== -->
                    <div class="bg-pink-300 border-4 border-black rounded-[2rem] p-5 md:p-8 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]">

                        <h3 class="text-2xl md:text-3xl font-black mb-6 inline-flex items-center gap-2">
                            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" stroke-width="2.5"/>
                                <path d="M7 11V7a5 5 0 0110 0v4" stroke-width="2.5"/>
                            </svg>
                            Ubah Password
                        </h3>

                        @if (session('status') === 'password-updated')
                            <div class="mb-6 bg-lime-300 border-4 border-black p-3 md:p-4 rounded-2xl font-black shadow-[4px_4px_0px_#000] flex items-center gap-2">
                                <svg class="w-5 h-5 md:w-6 md:h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="11" width="18" height="11" rx="2" stroke-width="2.5"/>
                                    <path d="M7 11V7a5 5 0 0110 0v4" stroke-width="2.5"/>
                                </svg>
                                <span class="text-sm md:text-base">Password berhasil diperbarui</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}" class="space-y-5 md:space-y-6">

                            @csrf
                            @method('PUT')

                            <!-- PASSWORD LAMA -->
                            <div class="relative">
                                <label class="block font-black mb-2 text-sm md:text-base">Password Lama</label>

                                <input id="current_password"
                                       type="password"
                                       name="current_password"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 pr-14 md:px-5 md:py-4 font-bold text-sm md:text-base">

                                <button type="button"
                                        onclick="togglePassword('current_password', this)"
                                        class="absolute right-4 top-10 md:top-12 text-black">
                                    <!-- Mata terbuka default -->
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- PASSWORD BARU -->
                            <div class="relative">
                                <label class="block font-black mb-2 text-sm md:text-base">Password Baru</label>

                                <input id="new_password"
                                       type="password"
                                       name="password"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 pr-14 md:px-5 md:py-4 font-bold text-sm md:text-base">

                                <button type="button"
                                        onclick="togglePassword('new_password', this)"
                                        class="absolute right-4 top-10 md:top-12 text-black">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- KONFIRMASI -->
                            <div class="relative">
                                <label class="block font-black mb-2 text-sm md:text-base">Konfirmasi Password</label>

                                <input id="confirm_password"
                                       type="password"
                                       name="password_confirmation"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 pr-14 md:px-5 md:py-4 font-bold text-sm md:text-base">

                                <button type="button"
                                        onclick="togglePassword('confirm_password', this)"
                                        class="absolute right-4 top-10 md:top-12 text-black">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>

                            <button class="px-6 py-3 md:px-8 md:py-4 bg-yellow-300 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition text-sm md:text-base">
                                Update Password
                            </button>

                        </form>

                    </div>

                    <!-- ===================================================== -->
                    <!-- DELETE ACCOUNT -->
                    <!-- ===================================================== -->
                    <div class="bg-red-400 border-4 border-black rounded-[2rem] p-5 md:p-8 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]">

                        <h3 class="text-2xl md:text-3xl font-black mb-6 inline-flex items-center gap-2">
                            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            Hapus Akun
                        </h3>

                        <form method="POST"
                              action="{{ route('profile.destroy') }}"
                              onsubmit="return confirm('Yakin ingin menghapus akun?')"
                              class="space-y-5 md:space-y-6">

                            @csrf
                            @method('DELETE')

                            <div>
                                <label class="block font-black mb-2 text-sm md:text-base">Password</label>
                                <input type="password" name="password"
                                       class="w-full border-4 border-black rounded-2xl px-4 py-3 md:px-5 md:py-4 font-bold text-sm md:text-base">
                            </div>

                            <button class="px-6 py-3 md:px-8 md:py-4 bg-black text-white border-4 border-white rounded-2xl font-black shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition text-sm md:text-base">
                                Hapus Akun
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- SCRIPT TOGGLE PASSWORD -->
    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);

            if (input.type === "password") {
                input.type = "text";
                // Ganti icon ke mata tertutup (eye-slash)
                btn.innerHTML = `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.228 6.228A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-4.293 5.227"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 00-3-3"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                </svg>`;
            } else {
                input.type = "password";
                // Ganti icon ke mata terbuka
                btn.innerHTML = `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>`;
            }
        }
    </script>

</x-app-layout>