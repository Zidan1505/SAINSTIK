<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Removed duplicate font imports and Tailwind config since they're already in layout -->
    <!-- Modern gradient background -->
    <div class="z-10 min-h-screen bg-gradient-to-br from-blue-50 to-gray-100 font-inter">

        <!-- Enhanced hero section with better visual hierarchy and animations -->
        <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 text-white">
            <!-- Decorative background elements -->
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>

            <div class="z-10 relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <div class="text-center">
                    <div
                        class="mb-6 inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium text-blue-100 border border-white/20">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Platform Terpercaya SAINSTIK 2025
                    </div>

                    <h1 class="text-4xl md:text-6xl font-bold font-nunito mb-6 text-balance leading-tight">
                        Hai Maba Polstat STIS!
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-yellow-300">Cari
                            Kost Pilihanmu</span> di Sini!
                    </h1>

                    <p class="text-xl md:text-2xl mb-10 text-blue-100 max-w-3xl mx-auto text-pretty leading-relaxed">
                        Platform terpercaya untuk menemukan kost terbaik di sekitar kampus STIS dengan filter lengkap
                        dan informasi akurat
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="/info-kos"
                            class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-amber-500 to-yellow-500 text-gray-900 font-semibold rounded-xl hover:from-amber-600 hover:to-yellow-600 transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Mulai Cari Kost
                        </a>

                        <a href="https://drive.google.com/file/d/1K6P4z07pCONQoaxGPvJdLHTsvte69C01/view?usp=sharing"
                            class="inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-white/20 transition-all duration-300 border border-white/20">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                            Lihat Guidebook
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced SAINSTIK Information Section with better card design and statistics -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                <div class="md:flex">
                    <div
                        class="md:w-1/3 bg-gradient-to-b from-white via-blue-500 to-blue-800 
            px-8 pb-8 pt-0 flex flex-col items-center justify-start relative overflow-hidden">
                        <!-- Decorative elements -->
                        <div class="relative z-10 items-center">
                            <img class="w-64 h-64 object-contain filter brightness-100 mb-3"
                                src="{{ asset('storage/images/Sainstik 2025.png') }}" alt="PMB STIS Logo">
                            <img class="w-64 h-64 object-contain filter brightness-100"
                                src="{{ asset('storage/images/logo_saintik.png') }}" alt="Logo Sainstik 2025">


                            <div class="text-center text-white">
                                <h3 class="text-2xl font-bold mb-2">SAINSTIK 2025</h3>
                                <p class="text-blue-100 text-sm">Sambut Insan Statistik 2025</p>
                            </div>
                        </div>
                        <p class="text-white text-lg text-justify leading-relaxed mb-8 mt-8">
                            SAINSTIK <span class="font-bold">(Sambut Insan Statistik)</span>
                            adalah rangkaian kegiatan  <span class="font-bold">penyambutan dan
                                pendampingan untuk mahasiswa baru</span>, khususnya Angkatan 67, yang bertujuan agar
                            mereka dapat  <span class="font-bold">beradaptasi</span> dengan baik
                            di lingkungan kampus.
                        </p>
                    </div>

                    <div class="md:w-2/3 p-8 lg:p-12">
                        <div class="mb-6">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-4">
                                Tentang SAINSTIK STIS 2025
                            </span>
                            <h2 class="text-3xl font-bold text-gray-900 font-nunito">Selamat Datang di SAINSTIK STIS
                                2025</h2>
                        </div>


                        <h3 class="text-2xl font-semibold text-gray-800 mb-4 font-nunito">Sainstik memiliki tiga
                            fokus
                            utama, yaitu:</h3>
                        <div class="bg-gradient-to-r text-justify from-blue-50 to-gray-50 rounded-xl p-6">
                            <ol class="list-decimal list-inside space-y-4 text-gray-700">
                                <li class="text-lg"><b>Pendampingan:</b> Berperan sebagai mentor dan fasilitator
                                    bagi
                                    mahasiswa baru Politeknik Statistika STIS.</li>
                                <li class="text-lg"><b>Pembinaan:</b> Memberikan arahan dan penguatan nilai-nilai
                                    akademik, spiritual, dan sosial guna mencapai keseimbangan didalamnya.
                                </li>
                                <li class="text-lg"><b>Pelayanan:</b> Memastikan kebutuhan dasar selama masa
                                    adaptasi
                                    mahasiswa baru terpenuhi.</li>
                            </ol>
                        </div>

                        <p class="text-gray-600 text-justify text-lg leading-relaxed mb-8 mt-7">
                            Pada awalnya, kegiatan Sainstik dikenal dengan nama <b>PMB (Penyambutan Mahasiswa Baru)
                                Rohis</b>,
                            yaitu salah satu <b>program kerja Kerohanian Islam (Rohis)</b> yang berfokus pada
                            <b>penyambutan
                                mahasiswa baru</b> serta mendukung proses adaptasi awal mereka <b>di lingkungan
                                kampus</b>. Kini,
                            kegiatan tersebut tetap dilanjutkan namun berada di bawah koordinasi <b>Direktorat
                                Jenderal
                                Kerohanian BEM Politeknik Statistika STIS</b>, dengan nama baru <b>Sainstik</b>.
                            Perubahan ini
                            dilakukan untuk <b>menyesuaikan struktur dan nomenklatur kegiatan</b>, sekaligus
                            memperluas
                            ruang
                            kolaborasi sehingga tidak hanya dikelola oleh Rohis, tetapi juga melibatkan
                            <b>Kerohanian
                                Kristen (Rohkris) dan Kerohanisan Hindu (Rohin)</b> secara bersama-sama.
                        </p>

                        <!-- Enhanced button grid with better visual hierarchy -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <a href="https://drive.google.com/file/d/1K6P4z07pCONQoaxGPvJdLHTsvte69C01/view?usp=sharing"
                                class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 font-semibold rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300 hover:shadow-lg border border-blue-200">
                                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                                Guidebook
                            </a>

                            <a href="https://pkkmb.stis.ac.id/"
                                class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 font-semibold rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300 hover:shadow-lg border border-blue-200">
                                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                                </svg>
                                Website PKKMB
                            </a>

                            <a href="https://docs.google.com/spreadsheets/d/12R9RGnoeDxC5CB2-sIUUwps_AoChfp0_v7rbJ7TZ7hU/edit?usp=sharing"
                                class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-amber-500 to-yellow-500 text-white font-semibold rounded-xl hover:from-amber-600 hover:to-yellow-600 transition-all duration-300 hover:shadow-lg">
                                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2">
                                    </path>
                                </svg>
                                Spreadsheet Kos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Enhanced About Website Section with better visual structure -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="bg-white rounded-3xl shadow-2xl p-8 lg:p-12 border border-gray-100">
                <div class="text-center mb-12">
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 mb-4">
                        Informasi Website
                    </span>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4 font-nunito">Tentang Website Ini</h2>
                    <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto">
                        Website ini menyediakan informasi mengenai kost-kostan di sekitar kampus STIS
                    </p>
                </div>

                <div class="grid lg:grid-cols-2 gap-12 items-start">
                    <!-- Instructions -->
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-6 font-nunito flex items-center">
                            <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Petunjuk Penggunaan Website
                        </h3>

                        <div class="space-y-4">
                            <div class="flex items-start space-x-3 p-4 bg-blue-50 rounded-xl border border-blue-100">
                                <div
                                    class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                                    1</div>
                                <p class="text-gray-700">Pengguna cukup masuk ke menu Info kos</p>
                            </div>

                            <div class="flex items-start space-x-3 p-4 bg-blue-50 rounded-xl border border-blue-100">
                                <div
                                    class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                                    2</div>
                                <div>
                                    <p class="text-gray-700 mb-2">Terdapat beberapa filter yang bisa dicoba:</p>
                                    <ul class="list-disc list-inside pl-4 space-y-1 text-gray-600 text-sm">
                                        <li>Pencarian berdasarkan nama kos</li>
                                        <li>Range harga sesuai budget</li>
                                        <li>Filter fasilitas yang diinginkan</li>
                                        <li>Tipe kos (putra/putri/campur)</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3 p-4 bg-blue-50 rounded-xl border border-blue-100">
                                <div
                                    class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                                    3</div>
                                <div>
                                    <p class="text-gray-700 mb-2">Fitur tambahan yang tersedia:</p>
                                    <ul class="list-disc list-inside pl-4 space-y-1 text-gray-600 text-sm">
                                        <li>Alamat kos dapat diklik untuk membuka Google Maps</li>
                                        <li>Nomor HP pemilik langsung terhubung ke WhatsApp</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3 p-4 bg-amber-50 rounded-xl border border-amber-200">
                                <div
                                    class="flex-shrink-0 w-6 h-6 bg-amber-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                                    !</div>
                                <p class="text-gray-700">Untuk ketersediaan kamar kos tidak selalu benar, harap
                                    menghubungi pemilik kos via WhatsApp untuk konfirmasi</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Section -->
                    <div class="lg:pl-8">
                        <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl p-8 text-white">
                            <h3 class="text-2xl font-semibold mb-4 font-nunito">Butuh Bantuan?</h3>
                            <p class="text-blue-100 mb-6">
                                Setelah mendapat kost yang diinginkan dan sudah menetap, harap segera menghubungi
                                contact person di bawah ini.
                            </p>

                            <a class="inline-flex items-center px-6 py-4 bg-white text-blue-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 transform hover:scale-105 shadow-lg w-full justify-center"
                                href="https://wa.me/6281275266488/">
                                <svg class="w-6 h-6 mr-3 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488" />
                                </svg>
                                <div class="text-left">
                                    <div class="text-sm text-gray-600">WhatsApp</div>
                                    <div class="font-bold">081275266488 (Akmil)</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
