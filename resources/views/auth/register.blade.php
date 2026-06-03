<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Lost & Found</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700;800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Space Grotesk', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f6f6f6] overflow-x-hidden min-h-screen relative">

    <!-- Floating Decoration -->
    <div class="absolute top-8 left-8 w-28 h-28 bg-pink-300 border-4 border-black rounded-3xl rotate-12 hidden lg:block shadow-[6px_6px_0px_#000]"></div>

    <div class="absolute bottom-10 right-10 w-36 h-36 bg-blue-400 border-4 border-black rounded-full hidden lg:block shadow-[6px_6px_0px_#000]"></div>

    <div class="absolute top-[12%] right-[12%] w-24 h-24 bg-lime-300 border-4 border-black rounded-2xl -rotate-6 hidden xl:block shadow-[5px_5px_0px_#000]"></div>

    <div class="absolute bottom-[15%] left-[10%] w-16 h-16 bg-yellow-300 border-4 border-black rounded-full hidden xl:block shadow-[5px_5px_0px_#000]"></div>

    <!-- Main -->
    <div class="min-h-screen flex items-start justify-center px-4 py-10 relative z-10">

        <div class="w-full max-w-2xl">

            <!-- Card -->
            <div class="bg-white border-4 border-black rounded-[2rem] p-8 md:p-12 shadow-[10px_10px_0px_#000]">

                <!-- Logo -->
                <div class="flex flex-col items-center text-center mb-10">

                    <div class="w-24 h-24 bg-yellow-300 border-4 border-black rounded-3xl flex items-center justify-center text-4xl font-black shadow-[5px_5px_0px_#000] mb-5">

                        LF

                    </div>

                    <h1 class="text-5xl md:text-6xl font-black tracking-tight leading-none">

                        Register

                    </h1>

                    <p class="text-gray-700 font-bold text-lg mt-4 max-w-md">

                        Buat akun untuk mulai menggunakan sistem
                        Lost & Found kampus.

                    </p>

                </div>

                <!-- FORM -->
                <form method="POST"
                      action="{{ route('register') }}"
                      class="space-y-6">

                    @csrf

                    <!-- Nama -->
                    <div>

                        <x-input-label
                            for="nama"
                            :value="'Nama Lengkap'"
                            class="font-black text-lg mb-3"
                        />

                        <x-text-input
                            id="nama"
                            class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 text-lg font-bold focus:ring-0 focus:border-black"
                            type="text"
                            name="nama"
                            :value="old('nama')"
                            required
                            autofocus
                            placeholder="Masukkan nama lengkap"
                        />

                        <x-input-error
                            :messages="$errors->get('nama')"
                            class="mt-3 text-red-600 font-bold"
                        />

                    </div>

                    <!-- NIM -->
                    <div>

                        <x-input-label
                            for="nim_nidn"
                            :value="'NIM'"
                            class="font-black text-lg mb-3"
                        />

                        <x-text-input
                            id="nim_nidn"
                            class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 text-lg font-bold focus:ring-0 focus:border-black"
                            type="text"
                            name="nim_nidn"
                            :value="old('nim_nidn')"
                            required
                            placeholder="Masukkan NIM"
                        />

                        <x-input-error
                            :messages="$errors->get('nim_nidn')"
                            class="mt-3 text-red-600 font-bold"
                        />

                    </div>

                    <!-- Email -->
                    <div>

                        <x-input-label
                            for="email"
                            :value="'Email'"
                            class="font-black text-lg mb-3"
                        />

                        <x-text-input
                            id="email"
                            class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 text-lg font-bold focus:ring-0 focus:border-black"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            placeholder="Masukkan email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-3 text-red-600 font-bold"
                        />

                    </div>

                    <!-- Nomor Telepon -->
                    <div>

                        <x-input-label
                            for="nomor_telepon"
                            :value="'Nomor Telepon'"
                            class="font-black text-lg mb-3"
                        />

                        <x-text-input
                            id="nomor_telepon"
                            class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 text-lg font-bold focus:ring-0 focus:border-black"
                            type="text"
                            name="nomor_telepon"
                            :value="old('nomor_telepon')"
                            placeholder="Masukkan nomor telepon"
                        />

                        <x-input-error
                            :messages="$errors->get('nomor_telepon')"
                            class="mt-3 text-red-600 font-bold"
                        />

                    </div>

                    <!-- Password -->
                    <div x-data="{ showPassword: false }">

                        <x-input-label
                            for="password"
                            :value="'Password'"
                            class="font-black text-lg mb-3"
                        />

                        <div class="relative">

                            <x-text-input
                                id="password"
                                x-bind:type="showPassword ? 'text' : 'password'"
                                class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 pr-16 text-lg font-bold focus:ring-0 focus:border-black"
                                name="password"
                                required
                                placeholder="Masukkan password"
                            />

                            <!-- Toggle -->
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-4 flex items-center"
                            >

                                <!-- Eye -->
                                <svg
                                    x-show="!showPassword"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-7 h-7 text-black"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5
                                             c4.478 0 8.268 2.943 9.542 7
                                             -1.274 4.057-5.064 7-9.542 7
                                             -4.477 0-8.268-2.943-9.542-7z" />
                                </svg>

                                <!-- Eye Slash -->
                                <svg
                                    x-show="showPassword"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-7 h-7 text-black"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M13.875 18.825A10.05 10.05 0 0112 19
                                             c-4.478 0-8.268-2.943-9.542-7
                                             a9.956 9.956 0 012.293-3.95" />

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M6.228 6.228A9.956 9.956 0 0112 5
                                             c4.478 0 8.268 2.943 9.542 7
                                             a9.97 9.97 0 01-4.293 5.227" />

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 3l18 18" />
                                </svg>

                            </button>

                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-3 text-red-600 font-bold"
                        />

                    </div>

                    <!-- Konfirmasi Password -->
                    <div x-data="{ showConfirmPassword: false }">

                        <x-input-label
                            for="password_confirmation"
                            :value="'Konfirmasi Password'"
                            class="font-black text-lg mb-3"
                        />

                        <div class="relative">

                            <x-text-input
                                id="password_confirmation"
                                x-bind:type="showConfirmPassword ? 'text' : 'password'"
                                class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 pr-16 text-lg font-bold focus:ring-0 focus:border-black"
                                name="password_confirmation"
                                required
                                placeholder="Konfirmasi password"
                            />

                            <!-- Toggle -->
                            <button
                                type="button"
                                @click="showConfirmPassword = !showConfirmPassword"
                                class="absolute inset-y-0 right-4 flex items-center"
                            >

                                <!-- Eye -->
                                <svg
                                    x-show="!showConfirmPassword"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-7 h-7 text-black"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5
                                             c4.478 0 8.268 2.943 9.542 7
                                             -1.274 4.057-5.064 7-9.542 7
                                             -4.477 0-8.268-2.943-9.542-7z" />
                                </svg>

                                <!-- Eye Slash -->
                                <svg
                                    x-show="showConfirmPassword"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-7 h-7 text-black"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M13.875 18.825A10.05 10.05 0 0112 19
                                             c-4.478 0-8.268-2.943-9.542-7
                                             a9.956 9.956 0 012.293-3.95" />

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M6.228 6.228A9.956 9.956 0 0112 5
                                             c4.478 0 8.268 2.943 9.542 7
                                             a9.97 9.97 0 01-4.293 5.227" />

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 3l18 18" />
                                </svg>

                            </button>

                        </div>

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-3 text-red-600 font-bold"
                        />

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full py-5 bg-pink-300 border-4 border-black rounded-3xl text-xl font-black shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all duration-200"
                    >

                        Register Sekarang

                    </button>

                    <!-- Login -->
                    <div class="pt-6 border-t-4 border-dashed border-black text-center">

                        <p class="font-bold text-gray-700 mb-4">
                            Sudah punya akun?
                        </p>

                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-6 py-4 bg-yellow-300 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                            Login

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>
</html>