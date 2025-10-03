<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
<!-- Enhanced navbar with gradient background, better typography, and improved visual hierarchy -->
<nav class="z-30 bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 shadow-2xl backdrop-blur-sm border-b border-blue-500/20"
    x-data="{ open: false, isOpen: false }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">
            <!-- Enhanced logo section with better spacing and branding -->
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0 bg-white/10 p-2 rounded-xl backdrop-blur-sm">
                    <img class="h-10 w-10 rounded-lg" src="{{ asset('storage/images/logo_saintik.png') }}"
                        alt="SAINSTIK 2025">
                </div>
                <div class="hidden md:block">
                    <h1 class="text-white font-bold text-xl tracking-wide">SAINSTIK 2025</h1>
                </div>
                <!-- Enhanced navigation links with better hover effects -->
                <div class="hidden md:block ml-10">
                    <div class="flex items-baseline space-x-6">
                        <x-nav-link href="/" :active="request()->is('/')"
                            class="text-white/90 hover:text-white hover:bg-white/10 px-4 py-2 rounded-lg font-medium transition-all duration-200 ease-in-out transform hover:scale-105">
                            Home
                        </x-nav-link>
                        <x-nav-link href="/info-kos" :active="request()->is('info-kos')"
                            class="text-white/90 hover:text-white hover:bg-white/10 px-4 py-2 rounded-lg font-medium transition-all duration-200 ease-in-out transform hover:scale-105">
                            Info Kos
                        </x-nav-link>
                        <!-- ✅ Tambahan menu Peta -->
                        <x-nav-link href="/peta" :active="request()->is('peta')"
                            class="text-white/90 hover:text-white hover:bg-white/10 px-4 py-2 rounded-lg font-medium transition-all duration-200 ease-in-out transform hover:scale-105">
                            Peta
                        </x-nav-link>
                    </div>
                </div>
            </div>

            @auth
                <div>
                    <!-- Enhanced user dropdown with better styling and amber accent -->
                    <button id="dropdownHoverButton" data-dropdown-toggle="dropdownHover" data-dropdown-trigger="hover"
                        class="text-white bg-white/10 hover:bg-amber-500 focus:ring-4 focus:ring-amber-300 font-medium rounded-xl text-sm px-3 py-4 text-center inline-flex items-center backdrop-blur-sm transition-all duration-200 ease-in-out transform hover:scale-105 shadow-lg"
                        type="button">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Selamat datang, {{ auth()->user()->name }}
                        <svg class="w-3 h-3 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4" />
                        </svg>
                    </button>

                    <!-- Enhanced dropdown menu with modern styling -->
                    <div id="dropdownHover"
                        class="z-50 hidden bg-white/95 backdrop-blur-md divide-y divide-gray-100 rounded-xl shadow-2xl w-56 border border-gray-200/50">
                        <ul class="py-3 text-sm text-gray-700" aria-labelledby="dropdownHoverButton">
                            @can('access-admin')
                                <li>
                                    <a href="info-kos/create"
                                        class="flex items-center px-4 py-3 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                                        <svg class="w-4 h-4 mr-3 text-blue-500 group-hover:text-blue-700" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Tambah Data Kos
                                    </a>
                                </li>
                                <li>
                                    <a href="/info-kos"
                                        class="flex items-center px-4 py-3 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                                        <svg class="w-4 h-4 mr-3 text-blue-500 group-hover:text-blue-700" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path
                                                d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                            </path>
                                        </svg>
                                        Edit Data Kos
                                    </a>
                                </li>
                            @endcan

                            <li class="border-t border-gray-100 mt-2 pt-2">
                                <form action="/logout" method="post">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200 group">
                                        <svg class="w-4 h-4 mr-3 text-red-500 group-hover:text-red-700" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 01-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @else
                <!-- Enhanced login button with amber accent and better styling -->
                <div class="hidden md:block">
                    <div class="ml-4 flex items-center md:ml-6">
                        <div class="relative ml-3">
                            <a href="/login"
                                class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 ease-in-out transform hover:scale-105 shadow-lg flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M3 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1zm7.707 3.293a1 1 0 010 1.414L9.414 9H17a1 1 0 110 2H9.414l1.293 1.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>Login</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endauth

            <!-- Enhanced mobile menu button with better styling -->
            <div class="-mr-2 flex md:hidden">
                <button type="button" @click="isOpen = !isOpen"
                    class="relative inline-flex items-center justify-center rounded-xl bg-white/10 p-3 text-white hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all duration-200 backdrop-blur-sm"
                    aria-controls="mobile-menu" aria-expanded="false">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{ 'hidden': isOpen, 'block': !isOpen }" class="block h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg :class="{ 'block': isOpen, 'hidden': !isOpen }" class="hidden h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Enhanced mobile menu with better styling and backdrop -->
    <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2"
        class="md:hidden bg-blue-800/95 backdrop-blur-md border-t border-blue-500/30" id="mobile-menu">
        <div class="space-y-2 px-4 pb-4 pt-4">
            <a href="/"
                class="block rounded-xl bg-blue-700/50 px-4 py-3 text-base font-medium text-white backdrop-blur-sm"
                aria-current="page">
                Home
            </a>
            <a href="/info-kos"
                class="block rounded-xl px-4 py-3 text-base font-medium text-white/90 hover:bg-blue-700/50 hover:text-white transition-all duration-200">
                Info Kos
            </a>
            <!-- Tambahan menu Peta untuk mobile -->
            <a href="/peta"
                class="block rounded-xl px-4 py-3 text-base font-medium text-white/90 hover:bg-blue-700/50 hover:text-white transition-all duration-200">
                Peta
            </a>
            @guest
                <a href="/login"
                    class="block rounded-xl bg-amber-500 hover:bg-amber-600 px-4 py-3 text-base font-medium text-white transition-all duration-200 mt-4">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
