<div x-data="{ open: false }">
    <!-- Toggle Sidebar -->
    <button @click="open = !open" class="fixed backdrop-blur-sm shadow-lg flex top-28 right-5 z-50 p-3 bg-blue-600 text-white rounded-xl shadow-lg">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M6 4v17l6-5 6 5V4z" />
        </svg>
        ({{ count($bookmarks) }})
    </button>
    <script>
        console.log(@json($bookmarks));
    </script>

    <!-- Sidebar -->
    <div x-show="open" @click.away="open = false"
        class="p-5 fixed z-50 top-0 right-0 w-96 h-screen bg-gradient-to-b from-blue-800 to-blue-600 text-white overflow-auto shadow-2xl transform transition-transform duration-300"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" x-cloak>

        <button @click="open = false"
            class="absolute top-4 right-4 text-white bg-blue-900 hover:bg-blue-700 w-8 h-8 rounded-full flex items-center justify-center font-bold shadow-lg">
            ✖
        </button>

        <h2 class="text-2xl font-bold mb-4 border-b border-blue-400 pb-2">Daftar Bookmark</h2>

        @forelse($bookmarks as $kost)
            <div onclick="window.location.href='/detail-kos/{{ $kost->slug }}'"
                class="z-10 cards group mb-5 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 cursor-pointer overflow-hidden transform hover:-translate-y-2 border border-gray-100">
                <!-- BookMark Button -->
                <livewire:bookmark-button :kost="$kost" :key="'sidebar-' . $kost->id" />
                <!-- Enhanced image section with better overlay and badges -->
                <div class="relative h-14 overflow-hidden">
                    <div class="absolute top-4 right-4">
                        <div class="flex flex-row gap-2">
                            <span
                                class="px-3 py-1.5 text-xs font-bold bg-gradient-to-r from-green-500 to-green-600 text-white rounded-full shadow-lg backdrop-blur-sm">
                                {{ $kost->kamar_kosong }} kamar tersedia
                            </span>
                            @if ($kost->tipe_kos)
                                <span
                                    class="px-3 py-1.5 text-xs font-bold bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full shadow-lg backdrop-blur-sm">
                                    {{ $kost->tipe_kos == 'Laki-Laki' ? 'Putra' : ($kost->tipe_kos == 'Campur' ? 'Campur' : 'Putri') }}
                                </span>
                            @endif
                        </div>
                    </div>


                </div>

                <!-- Enhanced card content with better typography and spacing -->
                <div class="p-3">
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
                    <div>
                        <div class="flex items-baseline">
                            <span class="text-lg font-bold text-amber mr-2">
                                Rp{{ intval($kost['harga_min']) == intval($kost['harga_max'])
                                    ? number_format(intval($kost['harga_min']), 0, ',', '.')
                                    : number_format(intval($kost['harga_min']), 0, ',', '.') .
                                        '-' .
                                        number_format(intval($kost['harga_max']), 0, ',', '.') }}
                            </span>
                            <span class="text-gray-500 text-sm font-medium">/bulan</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-200">Belum ada bookmark.</p>
        @endforelse
    </div>
</div>
