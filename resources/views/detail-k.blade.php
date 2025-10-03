<x-layout>
    <div class="mx-3 lg:mx-20">

        <div class="flex justify-start mt-10 lg:mt-20">
            <a href="/info-kos" class="text-indigo font-md text-indigo-600">Info Kos <span class="text-gray-500">/
                    {{ $kost->nama_kos }}</span> </a>
        </div>

        <div class="bg-white mt-5 rounded-xl">
            <div class="pt-6">
                <!-- Image gallery -->
                <div class="mx-auto mt-6 max-w-2xl sm:px-6" id="imgPreview">
                </div>

                <!-- Modal for image preview -->
                <div id="imagePreviewModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50">
                    <button id="closePreview"
                        class="absolute top-4 right-4 text-white text-3xl font-bold">&times;</button>
                    <img id="previewImage" src="" class="max-h-[90vh] max-w-[90vw] rounded-lg shadow-lg z-40"
                        alt="Preview">
                </div>


                <!-- Product info -->
                <div
                    class="mx-auto max-w-2xl px-4 pb-16 pt-10 sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:grid-rows-[auto,auto,1fr] lg:gap-x-8 lg:px-8 lg:pb-24 lg:pt-16">
                    <div class="lg:col-span-2 lg:border-r relative lg:border-gray-200 lg:pr-8">
                        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $kost['nama_kos'] }}
                        </h1>
                        <a href="{{ $kost['pinpoint'] == 'Tidak tahu' ? '' : $kost['pinpoint'] }}"
                            class="mt-1 mb-4">{{ $kost['lokasi'] }}</a>
                        <div class="absolute top-0 right-12 m-5">
                            <livewire:bookmark-button :kost="$kost" :key="'info-' . $kost->id" />
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="mt-4 lg:row-span-3 lg:mt-0">
                        <div class="border-b border-gray-200 pb-5">

                            <p class="text-3xl font-bold tracking-tight text-gray-900">
                                Rp{{ $kost['harga_min'] == $kost['harga_max'] ? $kost['harga_min'] : $kost['harga_min'] . '-' . $kost['harga_max'] }}
                                <span class="text-sm regular font-medium">/bulan</span>
                            </p>

                            <p class="italic">Pembayaran {{ $kost['tipe_bayar'] }}</p>
                            <p class="{{ $kost->kamar_kosong == 0 ? 'text-red-500' : 'text-green-500' }}">
                                {{ $kost->kamar_kosong == 0 ? 'Kamar habis' : 'Tersedia ' . $kost->kamar_kosong }}
                                kamar.
                            </p>

                        </div>


                        <form class="mt-4">
                            <!-- Colors -->
                            <div class="mt-4">
                                <div class="justify-between font-medium border-gray-200 border-b pb-4">
                                    <h3 class="text-sm text-gray-900">Batasan</h3>
                                    <div class="flex justify-between borderrounded-md mt-2 overflow-hidden">
                                        <x-mahasiswa-svg class="flex-shrink-0"
                                            style="<?php echo $kost['s_mahasiswa'] == 'Khusus mahasiswa Polstat STIS' ? '' : 'display:none;'; ?>"></x-mahasiswa-svg>
                                        <x-muslim-svg class="flex-shrink-0" style="<?php echo $kost['batasan_agama'] == 'Muslim saja' ? '' : 'display:none;'; ?>"></x-muslim-svg>
                                        <x-pria-svg class="flex-shrink-0" style="<?php echo $kost['tipe_kos'] == 'Laki-Laki' ? '' : 'display:none;'; ?>"></x-pria-svg>
                                        <x-wanita-svg class="flex-shrink-0" style="<?php echo $kost['tipe_kos'] == 'Perempuan' ? '' : 'display:none;'; ?>"></x-wanita-svg>
                                        <x-campuran-svg class="flex-shrink-0"
                                            style="<?php echo $kost['tipe_kos'] == 'Campur' ? '' : 'display:none;'; ?>"></x-campuran-svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Sizes -->
                            <div class="mt-5">
                                <div class="justify-between">
                                    <h3 class="text-sm font-medium text-gray-900">Pemilik</h3>
                                    <a href="https://wa.me/<?php echo $kost['telp_pemilik']; ?>"
                                        class="flex justify-between mt-4 border shadow-sm hover:bg-gray-50 border-gray-200 px-3 py-3 rounded-md">
                                        <div>
                                            <p class="text-2xl font-medium">{{ $kost['pemilik'] }}</p>
                                            <p class="">{{ $kost['telp_pemilik'] }}</p>
                                        </div>
                                        <img src="https://seeklogo.com/images/W/whatsapp-logo-0DBD89C8E2-seeklogo.com.png"
                                            class="h-10" alt="">
                                    </a>
                                </div>
                            </div>

                            <a href="{{ $kost->pinpoint }}"
                                class="mt-10 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Buka
                                di Maps</a>
                        </form>
                    </div>

                    <div
                        class="py-10 lg:col-span-2 lg:col-start-1 lg:border-r lg:border-gray-200 lg:pb-16 lg:pr-8 lg:pt-6">
                        <!-- Description and details -->
                        <div>
                            <h3 class="sr-only" style="display: none">Deskripsi</h3>

                            <div class="space-y-6 pb-5 border-b border-gray-100">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Informasi Kamar</h3>
                                    <div class="flex justify-between">
                                        <x-ac-svg style="<?php echo $kost['s_ac'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-ac-svg>
                                        <x-kipas-svg style="<?php echo $kost['s_kipasangin'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-kipas-svg>
                                        <x-kasur-svg style="<?php echo $kost['s_kasur'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-kasur-svg>
                                        <x-mesincuci-svg style="<?php echo $kost['s_mesincuci'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-mesincuci-svg>
                                        <x-listrik-svg style="<?php echo $kost['s_listrik'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-listrik-svg>
                                        <x-ventilasi-svg style="<?php echo $kost['s_ventilasi'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-ventilasi-svg>
                                        <x-mejabelajar-svg style="<?php echo $kost['s_mejabelajar'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-mejabelajar-svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Fasilitas</h3>
                                    <div class="flex justify-between">
                                        <x-wifi-svg style="<?php echo $kost['s_wifi'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-wifi-svg>
                                        <x-parkir-svg style="<?php echo $kost['s_parkir'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-parkir-svg>
                                        <x-dapur-svg style="<?php echo $kost['s_dapur'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-dapur-svg>
                                        <x-jemuran-svg style="<?php echo $kost['s_jemuran'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-jemuran-svg>

                                        <x-mesincuci-svg style="<?php echo $kost['s_mesincuci'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-mesincuci-svg>
                                        <x-listrik-svg style="<?php echo $kost['s_listrik'] == 'Tersedia' ? 'display:block' : 'display:none'; ?>"></x-listrik-svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Fasilitas Lainnya</h3>
                                    <ul class="text-sm">
                                        <li class="{{ $kost['s_lemari'] == 'Tersedia' ? '' : 'hidden' }}">Lemari</li>
                                        <li class="{{ $kost['s_kulkas'] == 'Tersedia' ? '' : 'hidden' }}">Kulkas</li>
                                        <li class="{{ $kost['s_rooftop'] == 'Tersedia' ? '' : 'hidden' }}">Rooftop</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10">
                            <h3 class="text-sm font-medium text-gray-900">Keterangan tambahan</h3>

                            <div class="mt-4 text-sm">
                                {{ $kost['deskripsi'] }}
                            </div>
                            <p class="mt-2 italic text-gray-400 text-sm">Terakhir diupdate : {{ $kost['updated_at'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <livewire:kost-comments :kost="$kost" :key="'comments-' . $kost->id" />
        </div>
    </div>

    </div>
    <script type="module">
        function carouselInit(urls) {
            const baseStorage = "{{ asset('storage') }}";
            const carIMG = urls.map((src, i) => `
                            <div class="${i === 0 ? '' : 'hidden'} duration-700 ease-in-out" 
                                data-carousel-item id="carousel-item-${i}">
                                <img src="${baseStorage}/${src}"
                                    class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" 
                                    alt="...">
                            </div>
                        `).join('');

            const carInd = urls.map((_, i) => `
                            <button type="button" id="carousel-indicator-${i}" 
                                class="w-3 h-3 rounded-full bg-white/30 group-hover:bg-white/50" 
                                aria-current="${i === 0 ? 'true' : 'false'}" 
                                aria-label="Slide ${i + 1}" 
                                data-carousel-slide-to="${i}">
                            </button>
                        `).join('');

            // Inject carousel HTML to imgPreview
            document.getElementById('imgPreview').innerHTML = `
                                <div id="default-carousel" class="relative w-full" data-carousel="slide">
                                    <div id="image-wrapper" class="relative h-56 overflow-hidden rounded-lg md:h-96">
                                        ${carIMG}
                                    </div>
                                    <div id="carousel-indicators" 
                                        class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
                                        ${carInd}
                                    </div>
                                    <!-- Controls -->
                                    <button type="button" data-carousel-prev
                                        class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none">
                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 
                                            group-hover:bg-gray-300
                                            group-focus:ring-4 group-focus:ring-gray-800">
                                            <svg class="w-4 h-4 text-gray-800 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                                            </svg>
                                        </span>
                                    </button>
                                    <button type="button" data-carousel-next
                                        class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none">
                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 
                                            group-hover:bg-gray-300
                                            group-focus:ring-4 group-focus:ring-gray-800">
                                            <svg class="w-4 h-4 text-gray-800 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                                            </svg>
                                        </span>
                                    </button>
                                </div>`;

            // === INIT FLOWBITE CAROUSEL ===
            const carouselElement = document.getElementById('default-carousel');
            const items = Array.from(urls, (_, i) => ({
                position: i,
                el: document.getElementById(`carousel-item-${i}`)
            }));
            const options = {
                defaultPosition: 0,
                interval: 3000,
                indicators: {
                    activeClasses: 'bg-skyblue hover:bg-gray dark:bg-gray-800',
                    inactiveClasses: 'bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800',
                    items: Array.from(urls, (_, i) => ({
                        position: i,
                        el: document.getElementById(`carousel-indicator-${i}`)
                    }))
                }
            };
            const carousell = new Carousel(carouselElement, items, options, {
                id: 'default-carousel',
                override: true
            });

            carouselElement.querySelector('[data-carousel-prev]')?.addEventListener('click', () => carousell.prev());
            carouselElement.querySelector('[data-carousel-next]')?.addEventListener('click', () => carousell.next());
            const modal = document.getElementById("imagePreviewModal");
            const previewImg = document.getElementById("previewImage");
            const closeBtn = document.getElementById("closePreview");
            items.forEach(({
                el
            }) => {
                const img = el.querySelector("img");
                if (img) {
                    img.addEventListener("click", () => {
                        previewImg.src = img.src;
                        modal.classList.remove("hidden");
                        modal.classList.add("flex");
                    });
                }
            });

            // Close modal
            closeBtn.addEventListener("click", () => {
                modal.classList.add("hidden");
                modal.classList.remove("flex");
            });

            // Optional: close modal if click outside image
            modal.addEventListener("click", (e) => {
                if (e.target === modal) {
                    modal.classList.add("hidden");
                    modal.classList.remove("flex");
                }
            });
        }

        const kostIMG = @json($kostIMG).map(item => item.foto);
        if (kostIMG.length === 0) {
            kostIMG.push('images/unknownimg.jpg');
        }
        setTimeout(carouselInit(kostIMG), 1);
    </script>
</x-layout>
