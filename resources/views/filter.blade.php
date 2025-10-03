<div x-show="isFocus" x-transition @click.outside="isFocus = false"
    class="absolute top-full left-0 mt-2 bg-slate-50/80 shadow-xl p-5 block w-[400px] z-10 border rounded-lg space-y-2 backdrop-blur-xl">
    <div class="flex text-sm mb-2 justify-end">

        <a type="reset" href="{{ url('/info-kos') }}"
            class="py-1 px-2 mr-1 bg-blue-500 hover:bg-blue-600 rounded-xl text-white font-medium">Reset
            Filter</a>
        <button type="submit" class="py-1 px-2 ml-1 bg-green-500 hover:bg-green-600 rounded-xl text-white font-medium"
            @click="isFocus=!isFocus">Terapkan</button>

    </div>
    <label class="mt-4">
        <span class="text-gray-700 text-sm font-md">Harga:</span>
        <div class="md:inline-flex">
            <input name="harga_min" type="number" class="cursor-text text-sm w-full mt-1 p-2 border border-gray-200  rounded-xl"
                placeholder="Minimal" value="{{ $filters['harga_min'] ?? ''}}">
            <div class="mx-2 hidden md:block">
            </div>
            <input name="harga_max" type="text" class="cursor-text text-sm w-full mt-1 p-2 border border-gray-200 rounded-xl"
                placeholder="Maksimal" value="{{ $filters['harga_max'] ?? '' }}">
        </div>
    </label>

    <p class="font-medium">Batasan</p>
    <p class="text-sm text-gray-500">Batasan agama</p>
    <div class="grid grid-cols-2 gap-4 text-sm">
        <div class="flex items-center">
            <input type="radio" id="muslim_saja" name="batasan_agama" value="Muslim saja"
                class="mr-2 cursor-pointer text-sm border-gray-200" {{ (isset($filters['batasan_agama']) && $filters['batasan_agama'] == 'Muslim saja') ? 'checked' : '' }}>
            <label for="muslim_saja" class="cursor-pointer text-sm">Muslim saja</label>
        </div>
        <div class="flex items-center">
            <input type="radio" id="semua_agama" name="batasan_agama" value="Untuk semua agama"
                class="mr-2 cursor-pointer text-sm border-gray-200" {{ (isset($filters['batasan_agama']) && $filters['batasan_agama'] == 'Untuk semua agama') ? 'checked' : '' }}>
            <label for="semua_agama" class="cursor-pointer text-sm">Semua agama</label>
        </div>
    </div>
    <p class="text-sm text-gray-500">Tipe Kos</p>
    <div class="grid grid-cols-2 gap-4 text-sm">
        <div class="flex items-center">
            <input type="radio" id="Laki-laki" name="tipe_kos" value="Laki-Laki"
                class="mr-2 cursor-pointer text-sm border-gray-200" {{ (isset($filters['tipe_kos']) && $filters['tipe_kos'] == 'Laki-laki') ? 'checked' : '' }}>
            <label for="Laki-laki" class="cursor-pointer text-sm">Laki-Laki</label>
        </div>
        <div class="flex items-center">
            <input type="radio" id="Perempuan" name="tipe_kos" value="Perempuan"
                class="mr-2 cursor-pointer text-sm border-gray-200" {{ (isset($filters['tipe_kos']) && $filters['tipe_kos'] == 'Perempuan') ? 'checked' : '' }}>
            <label for="Perempuan" class="cursor-pointer text-sm">Perempuan</label>
        </div>
        <div class="flex items-center">
            <input type="radio" id="Campur" name="tipe_kos" value="Campur"
                class="mr-2 cursor-pointer text-sm border-gray-200" {{ (isset($filters['tipe_kos']) && $filters['tipe_kos'] == 'Campur') ? 'checked' : '' }}>
            <label for="Campur" class="cursor-pointer text-sm">Campur</label>
        </div>
    </div>
    <p class="text-sm text-gray-500">Batasan Mahasiswa</p>
    <div class="grid grid-cols-2 gap-4 text-sm">
        <div class="flex items-center">
            <input type="radio" id="Khusus-Mahasiswa-STIS" name="batasan_mahasiswa" value="Khusus Mahasiswa STIS"
                class="mr-2 cursor-pointer text-sm border-gray-200" {{ (isset($filters['batasan_mahasiswa']) && $filters['batasan_mahasiswa'] == 'Khusus Mahasiswa STIS') ? 'checked' : '' }}>
            <label for="Khusus-Mahasiswa-STIS" class="cursor-pointer text-sm">Khusus Mahasiswa STIS</label>
        </div>
        <div class="flex items-center">
            <input type="radio" id="Umum" name="batasan_mahasiswa" value="Umum"
                class="mr-2 cursor-pointer text-sm border-gray-200" {{ (isset($filters['batasan_mahasiswa']) && $filters['batasan_mahasiswa'] == 'Umum') ? 'checked' : '' }}>
            <label for="Umum" class="cursor-pointer text-sm">Umum</label>
        </div>
    </div>
    <p>Fasilitas</p>
    <div class="grid grid-cols-2 gap-2">
        <div>
            <input type="checkbox" id="s_ac" name="s_ac" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_ac']) && $filters['s_ac'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_ac" class="cursor-pointer text-sm">AC</label>
        </div>
        <div>
            <input type="checkbox" id="s_kasur" name="s_kasur" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_kasur']) && $filters['s_kasur'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_kasur" class="cursor-pointer text-sm">Kasur</label>
        </div>
        <div>
            <input type="checkbox" id="s_mejabelajar" name="s_mejabelajar" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_mejabelajar']) && $filters['s_mejabelajar'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_mejabelajar" class="cursor-pointer text-sm">Meja belajar</label>
        </div>
        <div>
            <input type="checkbox" id="s_wifi" name="s_wifi" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_wifi']) && $filters['s_wifi'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_wifi" class="cursor-pointer text-sm">Wi-Fi</label>
        </div>
        <div>
            <input type="checkbox" id="s_mesincuci" name="s_mesincuci" class="cursor-pointer cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_mesincuci']) && $filters['s_mesincuci'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_mesincuci" class="cursor-pointer text-sm cursor-pointer">Mesin cuci</label>
        </div>
        <div>
            <input type="checkbox" id="s_kipasangin" name="s_kipasangin" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_kipasangin']) && $filters['s_kipasangin'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_kipasangin" class="cursor-pointer text-sm">Kipas</label>
        </div>
        <div>
            <input type="checkbox" id="s_listrik" name="s_listrik" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Sudah termasuk biaya kos" {{ (isset($filters['s_listrik']) && $filters['s_listrik'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_listrik" class="cursor-pointer text-sm">Listrik</label>
        </div>
        <div>
            <input type="checkbox" id="s_dapur" name="s_dapur" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_dapur']) && $filters['s_dapur'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_dapur" class="cursor-pointer text-sm">Dapur</label>
        </div>
        <div>
            <input type="checkbox" id="s_rooftop" name="s_rooftop" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_rooftop']) && $filters['s_rooftop'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_rooftop" class="cursor-pointer text-sm">Rooftop</label>
        </div>
        <div>
            <input type="checkbox" id="s_parkir" name="s_parkir" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_parkir']) && $filters['s_parkir'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_parkir" class="cursor-pointer text-sm">Parkir Motor</label>
        </div>
        <div>
            <input type="checkbox" id="s_lemari" name="s_lemari" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_lemari']) && $filters['s_lemari'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_lemari" class="cursor-pointer text-sm">Lemari</label>
        </div>
        <div>
            <input type="checkbox" id="s_jemuran" name="s_jemuran" class="cursor-pointer text-sm rounded mr-2 border-gray-200"
                value="Tersedia" {{ (isset($filters['s_jemuran']) && $filters['s_jemuran'] == 'Tersedia') ? 'checked' : '' }}>
            <label for="s_jemuran" class="cursor-pointer text-sm">Jemuran</label>
        </div>
        <div>
            <input type="checkbox" id="s_kamar_mandi" name="s_kamar_mandi"
                class="cursor-pointer text-sm rounded mr-2 border-gray-200" value="Dalam"
                {{ (isset($filters['s_kamar_mandi']) && $filters['s_kamar_mandi'] == 'Tersedia') ? 'checked' : '' }}
                >
            <label for="s_kamar_mandi" class="cursor-pointer text-sm">K.M. Dalam</label>
        </div>
    </div>
</div>
