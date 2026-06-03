<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lost & Found</title>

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

    <!-- ===================================================== -->
    <!-- FLOATING DECORATION -->
    <!-- ===================================================== -->

    <!-- Pink Square -->
    <div class="absolute top-8 left-8 w-32 h-32 bg-pink-300 border-4 border-black rounded-3xl rotate-12 hidden lg:block z-30 shadow-[6px_6px_0px_#000]"></div>

    <!-- Blue Circle -->
    <div class="absolute bottom-10 right-10 w-40 h-40 bg-blue-400 border-4 border-black rounded-full hidden lg:block z-30 shadow-[6px_6px_0px_#000]"></div>

    <!-- Lime Box -->
    <div class="absolute top-[12%] right-[10%] w-24 h-24 bg-lime-300 border-4 border-black rounded-2xl -rotate-6 hidden xl:block z-30 shadow-[5px_5px_0px_#000]"></div>

    <!-- Small White Circle -->
    <div class="absolute top-[22%] left-[45%] w-10 h-10 bg-white border-4 border-black rounded-full hidden xl:block z-30"></div>

    <!-- ===================================================== -->
    <!-- MAIN CONTAINER -->
    <!-- ===================================================== -->

    <div class="min-h-screen flex items-center justify-center px-4 py-10 relative z-20">

        <div class="w-full max-w-2xl">

            <!-- ===================================================== -->
            <!-- LOGIN CARD -->
            <!-- ===================================================== -->

            <div class="bg-white border-4 border-black rounded-[2rem] p-8 md:p-12 shadow-[10px_10px_0px_#000] relative z-10">

                <!-- Logo + Tombol Home -->
                <div class="flex items-center justify-between gap-4 mb-8 flex-wrap">
                    <!-- Logo & Nama Sistem -->
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-yellow-300 border-4 border-black rounded-2xl flex items-center justify-center text-2xl font-black shadow-[4px_4px_0px_#000]">
                            LF
                        </div>
                        <div>
                            <h1 class="text-3xl font-black">
                                Lost & Found
                            </h1>
                            <p class="font-bold text-gray-600">
                                Smart Campus System
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Home -->
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 bg-white border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Home
                    </a>
                </div>

                <!-- Heading -->
                <div class="mb-8">

                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-300 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-5">

                        Secure Login

                    </div>

                    <h2 class="text-5xl md:text-6xl font-black leading-none tracking-tight mb-4">

                        Login

                    </h2>

                    <p class="text-lg font-bold text-gray-700">

                        Masuk untuk mengakses sistem Lost & Found.

                    </p>

                </div>

                <!-- Session Status -->
                <x-auth-session-status
                    class="mb-6 p-4 bg-lime-300 border-4 border-black rounded-2xl font-bold"
                    :status="session('status')"
                />

                <!-- ===================================================== -->
                <!-- FORM -->
                <!-- ===================================================== -->

                <form method="POST"
                      action="{{ route('login') }}"
                      class="space-y-6">

                    @csrf

                    <!-- Email -->
                    <div>

                        <x-input-label
                            for="email"
                            :value="__('Email')"
                            class="font-black text-lg mb-3"
                        />

                        <x-text-input
                            id="email"
                            class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 text-lg font-bold focus:ring-0 focus:border-black"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-3 text-red-600 font-bold"
                        />

                    </div>

                    <!-- Password -->
                    <div>

                        <x-input-label
                            for="password"
                            :value="__('Password')"
                            class="font-black text-lg mb-3"
                        />

                        <div x-data="{ show: false }" class="relative">

                            <x-text-input
                                id="password"
                                x-bind:type="show ? 'text' : 'password'"
                                class="block mt-1 w-full rounded-2xl border-4 border-black bg-[#f6f6f6] px-5 py-4 pr-16 text-lg font-bold focus:ring-0 focus:border-black"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                            />

                            <!-- Toggle Button -->
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-4 flex items-center text-black font-black"
                            >

                                <!-- Eye Open -->
                                <svg
                                    x-show="!show"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-7 h-7"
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
                                    x-show="show"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-7 h-7"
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
                                          d="M15 12a3 3 0 00-3-3" />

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

                    <!-- Remember -->
                    <div class="flex items-center justify-between flex-wrap gap-4">

                        <label for="remember_me"
                               class="inline-flex items-center gap-3">

                            <input
                                id="remember_me"
                                type="checkbox"
                                class="w-5 h-5 border-4 border-black rounded"
                                name="remember"
                            >

                            <span class="font-black">
                                Remember me
                            </span>

                        </label>

                        @if (Route::has('password.request'))

                            <a href="{{ route('password.request') }}"
                               class="font-black underline hover:text-blue-600 transition-all">

                                Forgot password?

                            </a>

                        @endif

                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="w-full py-5 bg-blue-400 border-4 border-black rounded-3xl text-xl font-black shadow-[6px_6px_0px_#000] hover:-translate-y-1 hover:translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all duration-200"
                    >

                        Login Sekarang

                    </button>

                    <!-- Register -->
                    @if (Route::has('register'))

                        <div class="pt-6 border-t-4 border-dashed border-black text-center">

                            <p class="font-bold text-gray-700 mb-4">

                                Belum punya akun?

                            </p>

                            <a href="{{ route('register') }}"
                               class="inline-flex items-center px-6 py-4 bg-pink-300 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                                Register

                            </a>

                        </div>

                    @endif

                </form>

            </div>

        </div>

    </div>

</body>
</html>