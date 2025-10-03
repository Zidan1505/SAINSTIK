<x-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="lg:mx-10">
        <div class="bg-white lg:mx-20 lg:rounded-xl lg:shadow-md lg:mt-20 p-10">
            @if (session('success'))
                <div id="alert-additional-content-3"
                    class="p-4 mb-4 text-green-800 border border-green-300 rounded-lg bg-green-50" role="alert">
                    <div class="flex items-center">
                        <svg class="shrink-0 w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                        </svg>
                        <span class="sr-only">Info</span>
                        <h3 class="text-lg font-medium">Berhasil Disimpan</h3>
                    </div>
                    <div class="mt-2 mb-4 text-sm">
                        <p>{{ session('success') }}</p>
                    </div>
                    <div class="flex">
                        <button type="button"
                            class="text-white bg-green-500 border border-green-800 hover:bg-green-900 hover:text-white focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center dark:hover:bg-green-600 dark:border-green-600 dark:text-green-400 dark:hover:text-white dark:focus:ring-green-800"
                            data-dismiss-target="#alert-additional-content-3" aria-label="Close">
                            tutup
                        </button>
                    </div>
                </div>
            @endif
            <form method="POST"
                action="{{ isset($kost) ? route('info-kos.update', $kost->id) : route('info-kos.store') }}"
                class="lg:mx-10" enctype="multipart/form-data">
                @if (isset($kost))
                    @method('PUT')
                @endif
                @csrf
                <div class="space-y-4">
                    <div class="pb-12">
                        <div class="mt-3 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                            <div class="sm:col-span-6 border-b border-gray-200 pb-6">
                                <p class="text-2xl font-bold">Form Menambahkan Info Kos</p>

                                <div class="sm:col-span-4 my-4">
                                    <label for="nama_kos" id="nama_kosan"
                                        class="block text-sm font-medium leading-6 text-gray-900">Nama
                                        Kos</label>
                                    <p class="text-sm text-gray-400">Anda dapat menggenerate nama kos dari nama pemilik
                                        kos.</p>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md flex space-x-2">
                                            <input type="text" name="nama_kos" id="nama_kos"
                                                value="{{ old('nama_kos', isset($kost) ? $kost->nama_kos : '') }}"
                                                class="pl-3 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"
                                                placeholder="">
                                            <button type="button" id="generateButton"
                                                class="font-medium text-white px-5 py-2 bg-blue-500 hover:bg-blue-600 rounded-xl">Generate</button>

                                            <button type="button" id="fill"
                                                class="font-medium text-white px-5 py-2 bg-green-500 hover:bg-blue-600 rounded-xl">fill
                                                data</button>
                                            @error('nama_kos')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="hidden sm:col-span-4 my-4">
                                    <label for="nama_kos"
                                        class="block text-sm font-medium leading-6 text-gray-900">Slug</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" name="slug" id="slug"
                                                value="{{ old('slug', isset($kost) ? $kost->slug : '') }}"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-4 my-4">
                                    <label for="pemilik" class="block text-sm font-medium leading-6 text-gray-900">Nama
                                        Pemilik</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" id="pemilik_kos" name="pemilik"
                                                value="{{ old('pimilik', isset($kost) ? $kost->pemilik : '') }}"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">
                                            @error('pemilik')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-4 my-4">
                                    <label for="telp_pemilik"
                                        class="block text-sm font-medium leading-6 text-gray-900">Nomor WA
                                        Pemilik</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" name="telp_pemilik" id="telp_pemilik"
                                                value="{{ old('telp_pemilik', isset($kost) ? $kost->telp_pemilik : '') }}"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">

                                            @error('telp_pemilik')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-4 my-4">
                                    <label for="kamar_kosong"
                                        class="block text-sm font-medium leading-6 text-gray-900">Kamar
                                        kosong tersedia</label>
                                    <div class="mt-2">
                                        <div class="sm:max-w-md">
                                            <input type="text" name="kamar_kosong" id="kamar_kosong"
                                                value="{{ old('kamar_kosong', isset($kost) ? $kost->kamar_kosong : '') }}"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                placeholder="">
                                            @error('kamar_kosong')
                                                <x-error>
                                                    {{ $message }}
                                                </x-error>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-6 flex">
                                    <div class="flex-1">
                                        <label for="lokasi"
                                            class="block text-sm font-medium leading-6 text-gray-900">Alamat
                                            Kos</label>
                                        <div class="mt-2">
                                            <div class="sm:max-w-md">
                                                <input id="lokasi" type="text" name="lokasi"
                                                    value="{{ old('lokasi', isset($kost) ? $kost->lokasi : '') }}"
                                                    class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    placeholder="">

                                                @error('lokasi')
                                                    <x-error>
                                                        {{ $message }}
                                                    </x-error>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-1 ml-20">
                                        <label for="pinpoint"
                                            class="block text-sm font-medium leading-6 text-gray-900">Pinpoint</label>
                                        <div class="">
                                            <div class="sm:max-w-md mt-2">
                                                <div class="flex space-x-2">
                                                    <input type="text" name="pinpoint" id="pinpoint"
                                                        value="{{ old('pinpoint', isset($kost) ? $kost->pinpoint : '') }}"
                                                        class="pl-3 block w-full sm:w-[300px] rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <a href="" id="maps"
                                                        class="py-2 px-5 rounded-xl bg-green-500 hover:bg-green-600 text-white font-medium"
                                                        style="display:none">Maps</a>
                                                </div>

                                                @error('pinpoint')
                                                    <x-error>
                                                        {{ $message }}
                                                    </x-error>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-6 flex mt-4">
                                    <div class="flex-1">
                                        <label for="harga"
                                            class="block text-sm font-medium leading-6 text-gray-900">Harga
                                            Kamar (PerBulan)</label>
                                        <p class="text-sm italic text-gray-500">Apabila tidak ada perbedaan harga,
                                            berikan harga
                                            sama pada field.</p>
                                        <div class="mt-2">
                                            <div class="flex rounded-xl sm:max-w-md">
                                                <input id="hargaMin" type="text" name="harga_min"
                                                    placeholder="Harga minimal"
                                                    value="{{ old('harga_min', isset($kost) ? $kost->harga_min : '') }}"
                                                    class="pl-2 mr-2 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                <input id="hargaMax" type="text" name="harga_max"
                                                    placeholder="Harga maksimal"
                                                    value="{{ old('harga_max', isset($kost) ? $kost->harga_max : '') }}"
                                                    class="pl-2 ml-2 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            </div>
                                        </div>
                                        @error('harga_min')
                                            <x-error>
                                                {{ $message }}
                                            </x-error>
                                        @enderror
                                        @error('harga_max')
                                            <x-error>
                                                {{ $message }}
                                            </x-error>
                                        @enderror
                                    </div>

                                    <div class="flex-1">
                                        <label for="tipe_bayar"
                                            class="block text-sm font-medium leading-6 text-gray-900">Tipe
                                            Pembayaran</label>
                                        <div class="mt-2">
                                            <select name="tipe_bayar"
                                                class="pl-3 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                <option value="Bulanan"
                                                    {{ old('tipe_bayar', isset($kost) ? $kost->tipe_bayar : '') == 'Bulanan' ? 'selected' : '' }}>
                                                    Bulanan</option>
                                                <option value="Tahunan"
                                                    {{ old('tipe_bayar', isset($kost) ? $kost->tipe_bayar : '') == 'Tahunan' ? 'selected' : '' }}>
                                                    Tahunan</option>
                                            </select>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-6 border-b border-gray-200 pb-6">
                                <p class="text-2xl font-bold">Batasan</p>
                                <div class="sm:col-span-6 my-4">
                                    <legend class="text-sm font-semibold leading-6 text-gray-900">Batasan Agama
                                    </legend>
                                    <div class="mt-4 flex space-x-8">
                                        <!-- Pilihan 1 -->
                                        <div class="flex items-center">
                                            <input id="muslim-saja" name="batasan_agama" type="radio"
                                                value="Muslim saja"
                                                {{ old('batasan_agama', isset($kost) ? $kost->batasan_agama : '') == 'Muslim saja' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="muslim-saja" class="ml-2 text-sm leading-6 text-gray-900">
                                                Muslim saja
                                            </label>
                                        </div>

                                        <!-- Pilihan 2 -->
                                        <div class="flex items-center">
                                            <input id="semua-agama" name="batasan_agama" type="radio"
                                                value="Untuk semua agama"
                                                {{ old('batasan_agama', isset($kost) ? $kost->batasan_agama : 'Untuk semua agama') == 'Untuk semua agama' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="semua-agama" class="ml-2 text-sm leading-6 text-gray-900">
                                                Diperbolehkan untuk semua agama
                                            </label>
                                        </div>
                                    </div>

                                </div>

                                @error('batasan_agama')
                                    <x-error>
                                        {{ $message }}
                                    </x-error>
                                @enderror


                                @php
                                    $options = ['Laki-Laki', 'Perempuan', 'Campur'];
                                    $selected = old('tipe_kos', $kost->tipe_kos ?? '');
                                @endphp

                                <fieldset>
                                    <legend class="text-sm font-semibold leading-6 text-gray-900">Tipe Kos</legend>
                                    <div class="mt-4 space-y-2">
                                        @foreach ($options as $value)
                                            <div class="relative flex gap-x-3">
                                                <div class="flex h-6 items-center">
                                                    <input id="tipe_kos_{{ $value }}" name="tipe_kos"
                                                        type="radio" value="{{ $value }}"
                                                        {{ $selected === $value ? 'checked' : '' }}
                                                        class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                </div>
                                                <div class="text-sm leading-6">
                                                    <label for="tipe_kos_{{ $value }}"
                                                        class="text-gray-900">{{ $value }}</label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('tipe_kos')
                                        <x-error>{{ $message }}</x-error>
                                    @enderror
                                </fieldset>


                                <div class="sm:col-span-6">
                                    <legend class="text-sm font-semibold leading-6 mt-4 text-gray-900">Siapa saja yang
                                        boleh
                                        kos disitu?</legend>
                                    <div class="mt-4 flex space-x-8">
                                        <!-- Pilihan 1 -->
                                        <div class="flex items-center">
                                            <input id="umum" checked name="batasan_mahasiswa" type="radio"
                                                value="umum"{{ old('batasan_mahasiswa', isset($kost) ? $kost->batasan_mahasiswa : '') == 'umum' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="umum"
                                                class="ml-2 text-sm leading-6 text-gray-900">Umum</label>
                                        </div>
                                        <!-- Pilihan 2 -->
                                        <div class="flex items-center">
                                            <input id="" name="batasan_mahasiswa" type="radio"
                                                value="Khusus Mahasiswa STIS"{{ old('batasan_mahasiswa', isset($kost) ? $kost->batasan_mahasiswa : '') == 'Khusus Mahasiswa STIS' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label for="khusus-stis"
                                                class="ml-2 text-sm leading-6 text-gray-900">Khusus
                                                mahasiswa Polstat STIS</label>
                                        </div>

                                    </div>
                                    @error('batasan_mahasiswa')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                </div>
                            </div>

                            <div class="sm:col-span-6 border-b border-gray-200 pb-6">
                                <p class="text-2xl font-bold">Detail Kamar</p>
                                <div class="sm:col-span-4 mt-4">
                                    <label for="luas"
                                        class="block text-sm font-medium leading-6 text-gray-900">Luas
                                        Kamar</label>
                                    <div class="mt-2">
                                        <div class="flex rounded-xl sm:max-w-md">
                                            <input id="panjangKamar" type="number" name="panjang"
                                                placeholder="Panjang"
                                                value="{{ old('panjang', isset($kost) ? $kost->panjang : '') }}"
                                                step="0.01"
                                                class="pl-3 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-200 sm:text-sm sm:leading-6">
                                            <input id="lebarKamar" type="number" name="lebar" placeholder="Lebar"
                                                value="{{ old('panjang', isset($kost) ? $kost->lebar : '') }}"
                                                step="0.01"
                                                class="ml-2 pl-3 block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-200 sm:text-sm sm:leading-6">
                                        </div>
                                    </div>
                                    @error('panjang')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                    @error('lebar')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                </div>



                                <div class="sm:col-span-6 flex mt-4">
                                    <div class="flex-1">
                                        <label for="listrik"
                                            class="block text-sm font-medium leading-6 text-gray-900">Besar
                                            daya listrik (VA / Watt)</label>

                                        <div class="mt-2">
                                            <div class="sm:max-w-md">
                                                <input id="dayaListrik" type="text" name="watt_listrik"
                                                    value="{{ old('watt_listrik', isset($kost) ? $kost->watt_listrik : '') }}"
                                                    class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    placeholder="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex-1 ml-4">
                                        <label for="country"
                                            class="block text-sm font-medium leading-6 text-gray-900">Tipe
                                            Pembayaran</label>
                                        <div class="mt-2">
                                            <select id="country" name="s_listrik" autocomplete="country-name"
                                                class="pl-3  block w-full rounded-xl border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-200 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                <option value="Sudah termasuk biaya kos"
                                                    {{ old('s_listrik', isset($kost) ? $kost->s_listrik : '') == 'Sudah termasuk biaya kos' ? 'selected' : '' }}>
                                                    Sudah termasuk biaya kos</option>
                                                <option value="Di luar biaya kos"
                                                    {{ old('s_listrik', isset($kost) ? $kost->s_listrik : '') == 'Di luar biaya kos' ? 'selected' : '' }}>
                                                    Di luar biaya kos</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="sm:col-span-6 mt-4">
                                    <legend class="text-sm font-semibold leading-6 text-gray-900">Kamar mandi</legend>
                                    <div class="mt-4 flex space-x-8">
                                        <!-- Pilihan 1 -->
                                        <div class="flex items-center">
                                            <input name="s_kamar_mandi" type="radio" checked
                                                value="Dalam"{{ old('s_kamar_mandi', isset($kost) ? $kost->s_kamar_mandi : '') == 'Dalam' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label
                                                class="ml-2 text-sm font-medium leading-6 text-gray-900">Dalam</label>
                                        </div>
                                        <!-- Pilihan 2 -->
                                        <div class="flex items-center">
                                            <input name="s_kamar_mandi" type="radio"
                                                value="Luar"{{ old('s_kamar_mandi', isset($kost) ? $kost->s_kamar_mandi : '') == 'Luar' ? 'checked' : '' }}
                                                class="h-4 w-4 border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                            <label
                                                class="ml-2 text-sm font-medium leading-6 text-gray-900">Luar</label>
                                        </div>
                                    </div>
                                    @error('s_kamar_mandi')
                                        <x-error>
                                            {{ $message }}
                                        </x-error>
                                    @enderror
                                </div>

                                <div class="space-y-6 mt-4">

                                    <!-- Grup Fasilitas Tambahan -->
                                    <div>
                                        <legend class="text-sm font-semibold leading-6 text-gray-900">Fasilitas
                                            Tambahan
                                        </legend>
                                        @php
                                            $fasilitass = [
                                                's_wifi' => 'Wifi',
                                                's_kipasangin' => 'Kipas Angin',
                                                's_ac' => 'AC',
                                                's_ventilasi' => 'Ventilasi',
                                                's_kasur' => 'Kasur',
                                                's_mejabelajar' => 'Meja Belajar',
                                                's_lemari' => 'Lemari',
                                                's_kulkas' => 'Kulkas',
                                                's_mesincuci' => 'Mesin Cuci',
                                                's_rooftop' => 'Rooftop',
                                                's_dapur' => 'Dapur',
                                                's_jemuran' => 'Jemuran Bersama',
                                                's_parkir' => 'Parkiran',
                                            ];
                                        @endphp
                                        <div class="mt-2 space-y-2">
                                            @foreach ($fasilitass as $fasilitas => $label)
                                                <div class="relative flex gap-x-3 items-center">
                                                    <input id="{{ $fasilitas }}" name="{{ $fasilitas }}"
                                                        type="checkbox"
                                                        value="Tersedia"{{ old($fasilitas, isset($kost) ? $kost->{$fasilitas} : '') == 'Tersedia' ? 'checked' : '' }}
                                                        class="h-4 w-4 rounded border-gray-200 text-indigo-600 focus:ring-indigo-600">
                                                    <label for="ac"
                                                        class="text-sm text-gray-900">{{ $label }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>


                                <div class="col-span-full mt-4">
                                    <label for="about"
                                        class="block text-sm font-medium leading-6 text-gray-900">Keterangan
                                        Tambahan</label>
                                    <div class="mt-2">
                                        <textarea id="about" name="deskripsi" rows="3"
                                            class="block w-full rounded-xl border-0 p-2 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            {{ old('deskripsi', isset($kost) ? $kost->deskripsi : '') }}
                                            </textarea>
                                    </div>
                                    <p class="mt-3 text-sm leading-6 text-gray-600">Tambahkan keterangan yang belum
                                        tercakup
                                        dalam form.</p>
                                </div>
                            </div>

                            <div class="col-span-full">
                                <label for="cover-photo" class="block text-sm font-medium leading-6 text-gray-900">
                                    Foto Kos-Kosan
                                </label>

                                <div class="mt-2 rounded-lg border border-dashed border-gray-900/25 p-4">
                                    <div id="preview-container" class="grid grid-cols-5 gap-10">


                                        @isset($kostImage)
                                            @foreach ($kostImage as $image)
                                                <div class="relative group">
                                                    <img src="{{ asset('storage/' . $image->foto) }}"
                                                        class="w-24 h-24 object-cover rounded">
                                                    <label class="absolute bottom-1 left-1 bg-white text-s px-1 rounded">
                                                        <input type="checkbox" name="hapus_foto[]"
                                                            value="{{ $image->id }}">
                                                        Hapus
                                                    </label>
                                                </div>
                                            @endforeach
                                        @endisset
                                    </div>

                                    <div class="text-center mt-4">
                                        <svg id="gambar-euy" class="mx-auto h-12 w-12 text-gray-300"
                                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" clip-rule="evenodd" />
                                        </svg>
                                        <div class="mt-4 text-sm leading-6 text-gray-600">
                                            <label for="file-upload"
                                                class="relative cursor-pointer rounded-xl bg-blue-100 font-semibold text-blue-500 p-2">
                                                <span id="ket" class="px-2">Upload file</span>
                                                <input id="file-upload" name="foto[]" type="file" multiple
                                                    class="sr-only" onchange="previewImg(event)">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="border-b">
                        <div class="mt-10 space-y-10">


                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-x-6 pb-10">
                    <button type="submit"
                        class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Kirim</button>
                </div>
            </form>

        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const pp = document.getElementById("pinpoint");
        const maps = document.getElementById("maps");

        function updateMapsLink() {
            const value = pp.value.trim();
            if (value !== "") {
                maps.style.display = "block";
                // Set the href attribute for Google Maps search
                maps.href = pp.value;
            } else {
                maps.style.display = "none";
            }
        }
        // Add event listener to input field
        pp.addEventListener("input", updateMapsLink);

        // Initial check for page load
        updateMapsLink();

        document.addEventListener('DOMContentLoaded', function() {
            const nama_kos = document.querySelector('#nama_kos');
            const slug = document.querySelector('#slug');

            if (nama_kos) {
                nama_kos.addEventListener('input', function() {
                    fetch(`/create/checkSlug?nama_kos=${encodeURIComponent(nama_kos.value)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (slug) {
                                slug.value = data.slug;
                            } else {
                                console.error('Slug input not found');
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            } else {
                console.error('Nama kos input not found');
            }
        });


        function previewImg(event) {
            const files = event.target.files;
            const container = document.getElementById('preview-container');

            for (let i = 0; i < files.length; i++) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    let div = document.createElement('div');
                    div.classList.add('relative');
                    div.innerHTML = `
                                            <img src="${e.target.result}" class="w-24 h-24 object-cover rounded">
                                        `;
                    container.appendChild(div);
                }
                reader.readAsDataURL(files[i]);
            }
        }
        //autofill form
        $('#fill').on('click', function() {
            $('#nama_kos').val('Kos Ari');
            $('#slug').val('kos-ari');
            $('#pemilik_kos').val('Ari');
            $('#telp_pemilik').val('08123456789');
            $('#kamar_kosong').val('5');
            $('#lokasi').val('Jl. Contoh Alamat No. 123, Jakarta');
            $('#pinpoint').val('https://maps.google.com/?q=Jl.+Contoh+Alamat+No.+123,+Jakarta');
            $('#hargaMin').val('1000000');
            $('#hargaMax').val('1500000');
            $('#panjangKamar').val('4');
            $('#lebarKamar').val('3');
            $('#dayaListrik').val('1300');
        });
        const pemilik = document.getElementById('pemilik_kos');
        const namaKos = document.getElementById('nama_kos');
        const generateButton = document.getElementById('generateButton');

        function generateNamaKos() {
            namaKos.value = "Kos " + pemilik.value;
        }

        generateButton.addEventListener('click', generateNamaKos);
    </script>

</x-layout>
