<nav x-data="{ open: false }"
     class="sticky top-0 z-50 bg-[#f6f6f6] border-b-4 border-black">

    <!-- ===================================================== -->
    <!-- FLOATING DECORATION -->
    <!-- ===================================================== -->

    <div class="absolute top-4 left-10 w-12 h-12 bg-pink-300 border-4 border-black rounded-2xl rotate-12 hidden lg:block shadow-[4px_4px_0px_#000]"></div>

    <div class="absolute right-10 top-5 w-14 h-14 bg-yellow-300 border-4 border-black rounded-full hidden lg:block shadow-[4px_4px_0px_#000]"></div>

    <!-- ===================================================== -->
    <!-- NAVBAR -->
    <!-- ===================================================== -->

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="flex justify-between items-center h-20 md:h-24">

            <!-- LEFT -->
            <div class="flex items-center gap-4 md:gap-8">

                <!-- Logo -->
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 md:gap-4 group shrink-0">

                    <div class="w-12 h-12 md:w-16 md:h-16 bg-yellow-300 border-4 border-black rounded-2xl md:rounded-3xl flex items-center justify-center text-xl md:text-2xl font-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000] group-hover:-translate-y-1 group-hover:translate-x-1 transition-all duration-200">

                        LF

                    </div>

                    <div class="hidden sm:block">

                        <h1 class="text-xl md:text-3xl font-black tracking-tight leading-none">
                            Lost & Found
                        </h1>

                        <p class="font-bold text-gray-600 text-xs md:text-sm">
                            Smart Campus System
                        </p>

                    </div>

                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-3 lg:gap-4">

                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="!inline-flex !items-center !gap-2 !px-4 lg:!px-6 !py-2.5 lg:!py-3 !bg-blue-400 !border-4 !border-black !rounded-2xl !font-black !text-black !shadow-[4px_4px_0px_#000] hover:!-translate-y-1 hover:!translate-x-1 transition-all duration-200 !text-sm lg:!text-base">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard

                    </x-nav-link>

                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 px-4 lg:px-6 py-2.5 lg:py-3 bg-white border-4 border-black rounded-2xl font-black text-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm lg:text-base">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Home

                    </a>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="hidden md:flex items-center gap-3 lg:gap-4">

                <!-- User Card -->
                <div class="flex items-center gap-3 lg:gap-4 bg-white border-4 border-black rounded-3xl px-4 lg:px-5 py-2.5 lg:py-3 shadow-[5px_5px_0px_#000]">

                    <!-- Avatar -->
                    <div class="w-10 h-10 lg:w-14 lg:h-14 bg-pink-300 border-4 border-black rounded-2xl flex items-center justify-center text-lg lg:text-xl font-black shrink-0">

                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}

                    </div>

                    <!-- User Info -->
                    <div class="hidden lg:block">

                        <h3 class="font-black text-base leading-none">
                            {{ Auth::user()->nama }}
                        </h3>

                        <p class="text-sm font-bold text-gray-500 mt-1 truncate max-w-[120px]">
                            {{ Auth::user()->email }}
                        </p>

                    </div>

                </div>

                <!-- Dropdown -->
                <div x-data="{ dropdown: false }"
                     class="relative">

                    <button
                        @click="dropdown = !dropdown"
                        class="flex items-center gap-2 lg:gap-3 px-4 lg:px-6 py-2.5 lg:py-4 bg-lime-300 border-4 border-black rounded-2xl font-black shadow-[5px_5px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm lg:text-base">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="2.5"/>
                        </svg>
                        Menu

                        <svg class="w-4 h-4 lg:w-5 lg:h-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="3"
                                  d="M19 9l-7 7-7-7">
                            </path>

                        </svg>

                    </button>

                    <!-- Dropdown Content -->
                    <div x-show="dropdown"
                         @click.away="dropdown = false"
                         x-transition
                         class="absolute right-0 mt-4 w-64 lg:w-72 bg-white border-4 border-black rounded-3xl shadow-[8px_8px_0px_#000] overflow-hidden z-50">

                        <!-- Header -->
                        <div class="p-4 lg:p-6 bg-yellow-300 border-b-4 border-black">

                            <h3 class="text-xl lg:text-2xl font-black">
                                Account Menu
                            </h3>

                            <p class="font-bold text-gray-700 mt-1 text-sm lg:text-base">
                                Kelola akun Anda
                            </p>

                        </div>

                        <!-- Menu -->
                        <div class="p-3 lg:p-4 space-y-2 lg:space-y-3">

                            <!-- Profile -->
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 lg:gap-4 p-3 lg:p-4 bg-blue-400 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                                <svg class="w-6 h-6 lg:w-7 lg:h-7 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>

                                <div>

                                    <p class="text-base lg:text-lg">
                                        Profile
                                    </p>

                                    <p class="text-xs lg:text-sm text-gray-800">
                                        Edit akun Anda
                                    </p>

                                </div>

                            </a>

                            <!-- Logout -->
                            <form method="POST"
                                  action="{{ route('logout') }}">

                                @csrf

                                <button type="submit"
                                        class="w-full flex items-center gap-3 lg:gap-4 p-3 lg:p-4 bg-red-400 border-4 border-black rounded-2xl font-black shadow-[4px_4px_0px_#000] hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">

                                    <svg class="w-6 h-6 lg:w-7 lg:h-7 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>

                                    <div class="text-left">

                                        <p class="text-base lg:text-lg">
                                            Logout
                                        </p>

                                        <p class="text-xs lg:text-sm text-gray-800">
                                            Keluar dari sistem
                                        </p>

                                    </div>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ===================================================== -->
            <!-- MOBILE HAMBURGER -->
            <!-- ===================================================== -->

            <div class="flex md:hidden">

                <button
                    @click="open = ! open"
                    class="w-14 h-14 bg-pink-300 border-4 border-black rounded-2xl flex items-center justify-center shadow-[5px_5px_0px_#000]">

                    <svg class="h-7 w-7 text-black"
                         fill="none"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         stroke-width="3"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path :class="{'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>

    <!-- ===================================================== -->
    <!-- MOBILE MENU -->
    <!-- ===================================================== -->

    <div :class="{'block': open, 'hidden': ! open}"
         class="hidden md:hidden border-t-4 border-black bg-[#f6f6f6]">

        <div class="p-5 space-y-4">

            <!-- User Info -->
            <div class="bg-white border-4 border-black rounded-3xl p-4 shadow-[5px_5px_0px_#000]">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 bg-yellow-300 border-4 border-black rounded-2xl flex items-center justify-center text-xl font-black shrink-0">

                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}

                    </div>

                    <div class="min-w-0">

                        <h3 class="text-lg font-black truncate">
                            {{ Auth::user()->nama }}
                        </h3>

                        <p class="font-bold text-gray-600 text-sm truncate">
                            {{ Auth::user()->email }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-5 py-4 bg-blue-400 border-4 border-black rounded-3xl text-lg font-black shadow-[5px_5px_0px_#000]">

                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard

            </a>

            <!-- Home -->
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 px-5 py-4 bg-white border-4 border-black rounded-3xl text-lg font-black shadow-[5px_5px_0px_#000]">

                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Home

            </a>

            <!-- Profile -->
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-5 py-4 bg-yellow-300 border-4 border-black rounded-3xl text-lg font-black shadow-[5px_5px_0px_#000]">

                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profile

            </a>

            <!-- Logout -->
            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-5 py-4 bg-red-400 border-4 border-black rounded-3xl text-lg font-black shadow-[5px_5px_0px_#000]">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout

                </button>

            </form>

        </div>

    </div>

</nav>