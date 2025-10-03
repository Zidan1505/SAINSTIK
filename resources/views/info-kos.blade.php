<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Nunito+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'nunito': ['Nunito Sans', 'sans-serif'],
                    },
                    colors: {
                        'amber': '#FFC107',
                        'blue-primary': '#2563eb',
                    }
                }
            }
        }
    </script>
    
    <!-- Enhanced background with better gradient and modern layout structure -->
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-gray-50 font-inter">

        <!-- Modern header section with better typography and spacing -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold font-nunito mb-4 text-balance">
                        Temukan <span class="text-amber">Kost Impianmu</span>
                    </h1>
                    <p class="text-xl text-blue-100 max-w-2xl mx-auto text-pretty">
                        Jelajahi berbagai pilihan kost terbaik di sekitar kampus STIS
                    </p>
                </div>
            </div>
        </div>

        <!-- Enhanced search section with better visual hierarchy -->
        <div class="relative mt-8 mb-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <form action="/info-kos" method="GET" class="space-y-4">
                        <div class="relative">
                            <label x-data="{ isFocus: false }" class="block">
                                <div class="relative">
                                    <!-- Added click event to toggle filter and removed search button -->
                                    <input id="search-bar" @focus="isFocus = true" @blur="isFocus = false"
                                        @click="toggleFilter()" type="text"
                                        placeholder="Cari nama kost, lokasi, atau fasilitas..." name="search"
                                        value="{{ request('search') }}"
                                        class="w-full h-14 pl-14 pr-6 text-lg border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-300 bg-gray-50 focus:bg-white cursor-pointer">

                                    <div :class="{ 'text-blue-600': isFocus, 'text-gray-400': !isFocus }"
                                        class="absolute left-5 top-1/2 transform -translate-y-1/2 transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Filter positioned exactly below search bar with toggle functionality -->
                        <div id="filter-section"
                            class="hidden mt-6 pt-6 border-t border-gray-200 transition-all duration-300">

                            <!-- Centered filter container -->
                            <div class="max-w-4xl mx-auto">
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <div class="flex flex-wrap justify-center gap-4 mb-6">
                                        <button type="button" onclick="resetFilter()"
                                            class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-300 font-medium">
                                            Reset Filter
                                        </button>
                                        <button type="submit"
                                            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors duration-300 font-medium">
                                            Terapkan
                                        </button>
                                    </div>

                                    <!-- Filter grid centered layout -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                                        <!-- Harga Filter -->
                                        <div class="space-y-3">
                                            <h4 class="font-semibold text-gray-900">Harga:</h4>
                                            <div class="space-y-2">
                                                <input type="number" name="harga_min" placeholder="Minimal"
                                                    value="{{ request('harga_min') }}"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                                <input type="number" name="harga_max" placeholder="Maksimal"
                                                    value="{{ request('harga_max') }}"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                            </div>
                                        </div>

                                        <!-- Batasan Filter -->
                                        <div class="space-y-3">
                                            <h4 class="font-semibold text-gray-900">Batasan</h4>
                                            <div class="space-y-2">
                                                <label class="flex items-center">
                                                    <input type="radio" name="batasan_agama" value="Batasan agama"
                                                        {{ request('batasan_agama') == 'Batasan agama' ? 'checked' : '' }}
                                                        class="mr-2 text-blue-500">
                                                    <span class="text-sm">Batasan agama</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="radio" name="batasan_agama" value="Muslim saja"
                                                        {{ request('batasan_agama') == 'Muslim saja' ? 'checked' : '' }}
                                                        class="mr-2 text-blue-500">
                                                    <span class="text-sm">Muslim saja</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="radio" name="batasan_agama" value="Semua agama"
                                                        {{ request('batasan_agama') == 'Semua agama' ? 'checked' : '' }}
                                                        class="mr-2 text-blue-500">
                                                    <span class="text-sm">Semua agama</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Tipe Kos Filter -->
                                        <div class="space-y-3">
                                            <h4 class="font-semibold text-gray-900">Tipe Kos</h4>
                                            <div class="space-y-2">
                                                <label class="flex items-center">
                                                    <input type="radio" name="tipe_kos" value="Laki-Laki"
                                                        {{ request('tipe_kos') == 'Laki-Laki' ? 'checked' : '' }}
                                                        class="mr-2 text-blue-500">
                                                    <span class="text-sm">Laki-Laki</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="radio" name="tipe_kos" value="Perempuan"
                                                        {{ request('tipe_kos') == 'Perempuan' ? 'checked' : '' }}
                                                        class="mr-2 text-blue-500">
                                                    <span class="text-sm">Perempuan</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="radio" name="tipe_kos" value="Campur"
                                                        {{ request('tipe_kos') == 'Campur' ? 'checked' : '' }}
                                                        class="mr-2 text-blue-500">
                                                    <span class="text-sm">Campur</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Fasilitas Filter -->
                                        <div class="space-y-3">
                                            <h4 class="font-semibold text-gray-900">Fasilitas</h4>
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                @php
                                                    $fasilitas = [
                                                        'AC',
                                                        'Kasur',
                                                        'Meja belajar',
                                                        'Wi-Fi',
                                                        'Mesin cuci',
                                                        'Kipas',
                                                        'Listrik',
                                                        'Dapur',
                                                        'Rooftop',
                                                        'Parkir Motor',
                                                        'Lemari',
                                                        'Jemuran',
                                                        'K.M. Dalam',
                                                    ];
                                                @endphp
                                                @foreach ($fasilitas as $item)
                                                    <label class="flex items-center">
                                                        <input type="checkbox" name="fasilitas[]"
                                                            value="{{ $item }}"
                                                            {{ in_array($item, request('fasilitas', [])) ? 'checked' : '' }}
                                                            class="mr-2 text-blue-500">
                                                        <span class="text-xs">{{ $item }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Enhanced content section with better spacing and layout -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            @if ($kosts->count() > 0)
                <!-- Added results counter and sorting info -->
                <div class="mb-8">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-2xl font-bold text-gray-900 font-nunito">
                            Ditemukan {{ $kosts->count() }} Kost
                        </h2>
                        <div class="mt-2 sm:mt-0 text-sm text-gray-600">
                            Menampilkan hasil terbaik untuk Anda
                        </div>
                    </div>
                </div>
                <!-- Enhanced grid layout with better responsive design -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @foreach ($kosts as $kost)
                        <div onclick="window.location='{{ url('detail-kos/' . $kost->slug) }}'"
                            class="z-10 cards group bg-white rounded-2xl cursor-pointer shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden transform hover:-translate-y-2 border border-gray-100">
                            <!-- BookMark Button -->
                            <livewire:bookmark-button :kost="$kost" :key="'card-'.$kost->id"/>

                            <livewire:kost-like :kost="$kost" :key="'like-'.$kost->id"/>
                            <!-- Enhanced image section with better overlay and badges -->
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ $kost->foto ? asset('storage/' . $kost->foto) : asset('storage/images/unknownimg.jpg')}}"
                                    alt="{{ $kost->nama_kos }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <!-- Enhanced availability badge with better styling -->
                                <div class="absolute top-4 right-4">
                                    <div class="flex flex-col gap-2">
                                        <span
                                            class="px-3 py-1.5 text-xs font-bold bg-gradient-to-r from-green-500 to-green-600 text-white rounded-full shadow-lg backdrop-blur-sm">
                                            {{ $kost->kamar_kosong }} kamar tersedia
                                        </span>
                                        @if ($kost->tipe_kos)
                                            <span
                                                class="px-3 py-1.5 text-xs font-bold bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full shadow-lg backdrop-blur-sm">
                                                {{ $kost->tipe_kos == 'Laki-Laki' ? 'Putra' : ($kost->tipe_kos == 'Campur' ? 'campur' : 'Perempuan') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                </div>
                            </div>

                            <div class="p-6">
                                <h3
                                    class="text-xl font-bold text-gray-900 mb-3 font-nunito group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                                    {{ $kost['nama_kos'] }}
                                </h3>

                                <!-- Enhanced location section with better icon and styling -->
                                <div class="flex items-start text-gray-600 mb-4">
                                    <svg class="w-5 h-5 mr-2 mt-0.5 text-blue-500 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <a href="{{ $kost['pinpoint'] }}"
                                        class="text-sm hover:text-blue-600 transition-colors duration-300 line-clamp-2 font-medium">
                                        {{ $kost['lokasi'] }}
                                    </a>
                                </div>

                                <!-- Enhanced price section with better visual hierarchy -->
                                <div class="mb-6">
                                    <div class="flex items-baseline">
                                        <span class="text-3xl font-bold text-amber mr-2">
                                            Rp{{ intval($kost['harga_min']) == intval($kost['harga_max'])
                                                ? number_format(intval($kost['harga_min']), 0, ',', '.')
                                                : number_format(intval($kost['harga_min']), 0, ',', '.') .
                                                    '-' .
                                                    number_format(intval($kost['harga_max']), 0, ',', '.') }}
                                        </span>
                                        <span class="text-gray-500 text-sm font-medium">/bulan</span>
                                    </div>
                                </div>

                                @can('access-admin')
                                    <div class="flex space-x-2 pt-4 border-t border-gray-100">
                                        <a href="{{ url('info-kos/' . $kost->id . '/edit') }}"
                                            class="flex-1 text-center px-4 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                                            Edit
                                        </a>
                                        <form action="/detail-kos/{{ $kost->slug }}" method="post" class="flex-1">
                                            @method('delete')
                                            @csrf
                                            <button type="submit"
                                                class="w-full px-4 py-2.5 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg"
                                                onclick="return confirm('Apakah anda yakin ingin menghapus?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                    <livewire:bookmark-sidebar />
                </div>
            @else
                <!-- Enhanced empty state with better visual design -->
                <div class="text-center py-20">
                    <div class="max-w-md mx-auto">
                        <div
                            class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-full w-32 h-32 mx-auto mb-8 flex items-center justify-center">
                            <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 font-nunito">Tidak ada kost ditemukan</h3>
                        <p class="text-gray-600 text-lg mb-8">Coba ubah kata kunci pencarian atau filter yang digunakan
                            untuk menemukan kost yang sesuai.</p>
                        <a href="/info-kos"
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                </path>
                            </svg>
                            Reset Pencarian
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Updated JavaScript with proper toggle functionality -->
    <script>
        let filterVisible = false;

        function toggleFilter() {
            const filterSection = document.getElementById('filter-section');

            if (filterVisible) {
                filterSection.classList.add('hidden');
                filterVisible = false;
            } else {
                filterSection.classList.remove('hidden');
                filterVisible = true;
                // Smooth scroll to filter section
                setTimeout(() => {
                    filterSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                }, 100);
            }
        }

        function resetFilter() {
            // Reset all form inputs
            document.querySelectorAll('input[type="number"], input[type="text"]').forEach(input => {
                if (input.name !== 'search') input.value = '';
            });
            document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
                input.checked = false;
            });
        }

        // Keep existing search functionality intact
        let cards = document.querySelectorAll('.cards');
        let searchBar = document.getElementById('search-bar')
        searchBar.addEventListener('input', function() {
            searchParams = searchBar.value.toLowerCase();
            cards.forEach(card => {
                let namaKos = card.querySelector('h3').innerText.toLowerCase();
                if (namaKos.includes(searchParams)) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            })
        });
    </script>
</x-layout>
