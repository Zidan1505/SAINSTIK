<x-layout>
    <x-slot:title>Tambah Lokasi</x-slot:title>

    <div class="mx-auto max-w-7xl px-4 py-6">
        <header class="mb-6 flex items-center justify-between">
            <h1 class="text-xl font-bold text-blue-800 text-balance">Tambah Lokasi Baru</h1>
            <a
                href="{{ route('places.index') }}"
                class="inline-flex items-center gap-2 rounded-md border border-blue-200 bg-white px-3 py-2 text-blue-700 shadow hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                aria-label="Kembali ke Peta"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 19-7-7 7-7M3 12h18"/>
                </svg>
                <span>Kembali ke Peta</span>
            </a>
        </header>

        <div class="grid gap-6 md:grid-cols-2">
            <form
                action="{{ route('places.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-5 rounded-lg border border-blue-100 bg-white p-6 shadow"
            >
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-medium text-blue-900">Nama Tempat</label>
                    <input
                        type="text"
                        name="name"
                        class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Contoh: Kantin Utama"
                        required
                    >
                </div>

                <div>
                    <label for="category" class="mb-1 block text-sm font-medium text-blue-900">Kategori</label>
                    <div class="grid gap-2 md:grid-cols-2">
                        <select
                            id="category"
                            name="category"
                            class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-gray-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                            <option value="makan">Makan</option>
                            <option value="cukur">Cukur</option>
                            <option value="toko">Toko</option>
                            <option value="kampus">Kampus</option>
                            <option value="lainnya" selected>Lainnya</option>
                        </select>

                        <div class="flex items-center gap-3 rounded-md border border-blue-100 bg-blue-50 px-3 py-2">
                            <span class="text-xs text-blue-900">Preview Ikon:</span>
                            <span id="catIconPreview" class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500 font-bold text-white">L</span>
                            <span id="catLabel" class="text-sm font-medium text-blue-900">LAINNYA</span>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Pilih kategori agar ikon marker di peta menyesuaikan.</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-blue-900">Alamat</label>
                    <textarea
                        name="address"
                        rows="3"
                        class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Tuliskan alamat lengkap"
                        required
                    ></textarea>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-blue-900">Gambar</label>
                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        class="w-full rounded-md border border-blue-200 bg-white file:mr-3 file:rounded file:border-0 file:bg-blue-600 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-blue-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    <p class="mt-1 text-xs text-gray-500">Opsional. JPG/PNG, disarankan rasio persegi panjang.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-blue-900">Latitude</label>
                        <input
                            type="text"
                            name="latitude"
                            id="latitude"
                            class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="-6.2"
                            required
                        >
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-blue-900">Longitude</label>
                        <input
                            type="text"
                            name="longitude"
                            id="longitude"
                            class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="106.8"
                            required
                        >
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <p class="text-xs text-gray-500">Tip: klik pada peta untuk mengisi koordinat otomatis.</p>
                    <button
                        type="button"
                        id="locateMe"
                        class="inline-flex items-center gap-2 rounded-md border border-blue-200 bg-blue-50 px-3 py-2 text-sm font-medium text-blue-700 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Gunakan Lokasi Saya
                    </button>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Simpan Lokasi
                    </button>
                </div>
            </form>

            <div>
                <div class="mb-3 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                    Klik pada peta untuk memilih koordinat. Marker akan berpindah sesuai titik terakhir yang Anda klik.
                </div>
                <div id="map" class="h-[460px] w-full rounded-lg border border-blue-100 bg-white shadow"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Helper ikon kategori untuk preview & marker
            function getCategoryStyle(cat) {
                var config = {
                    makan:  { bg: '#2563eb', label: 'M' }, // blue-600
                    cukur:  { bg: '#14b8a6', label: 'C' }, // teal-500
                    toko:   { bg: '#f59e0b', label: 'T' }, // amber-500
                    lainnya:{ bg: '#6b7280', label: 'L' }, // gray-500
                };
                return config[(cat || 'lainnya').toLowerCase()] || config.lainnya;
            }
            function getCategoryIcon(cat) {
                var c = getCategoryStyle(cat);
                var html =
                  '<div style="width:28px;height:28px;display:flex;align-items:center;justify-content:center;border-radius:9999px;background:'+c.bg+';color:#fff;font-weight:700;font-size:12px;box-shadow:0 2px 6px rgba(0,0,0,0.25);border:2px solid rgba(255,255,255,0.9)">' +
                    c.label +
                  '</div>';
                return L.divIcon({
                    html: html,
                    className: 'custom-cat-icon',
                    iconSize: [28, 28],
                    iconAnchor: [14, 28],
                    popupAnchor: [0, -28],
                });
            }
            function updatePreview(cat) {
                var c = getCategoryStyle(cat);
                var prev = document.getElementById('catIconPreview');
                var lab = document.getElementById('catLabel');
                if (prev) {
                    prev.style.background = c.bg;
                    prev.textContent = c.label;
                }
                if (lab) lab.textContent = String(cat || 'lainnya').toUpperCase();
            }

            // Inisialisasi peta
            var initialCenter = [-6.231533493756624, 106.86426917399017];
            var map = L.map('map', {
                scrollWheelZoom: true,
                zoomControl: true,
            }).setView(initialCenter, 15);

            // Tile OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            var marker;
            var latInput = document.getElementById('latitude');
            var lngInput = document.getElementById('longitude');
            var catSelect = document.getElementById('category');

            function setMarker(lat, lng) {
                if (marker) {
                    map.removeLayer(marker);
                }
                var cat = catSelect ? catSelect.value : 'lainnya';
                marker = L.marker([lat, lng], { icon: getCategoryIcon(cat) }).addTo(map);
            }

            // Klik map untuk ambil koordinat
            map.on('click', function(e) {
                var lat = e.latlng.lat.toFixed(6);
                var lng = e.latlng.lng.toFixed(6);

                latInput.value = lat;
                lngInput.value = lng;
                setMarker(lat, lng);
            });

            // Tombol geolokasi
            var locateBtn = document.getElementById('locateMe');
            if (locateBtn && navigator.geolocation) {
                locateBtn.addEventListener('click', function() {
                    navigator.geolocation.getCurrentPosition(function(pos) {
                        var lat = pos.coords.latitude.toFixed(6);
                        var lng = pos.coords.longitude.toFixed(6);
                        latInput.value = lat;
                        lngInput.value = lng;
                        map.setView([lat, lng], 16);
                        setMarker(lat, lng);
                    }, function() {
                        alert('Tidak dapat mengakses lokasi. Pastikan izin lokasi aktif.');
                    });
                });
            }

            // Update preview & marker saat kategori berubah
            if (catSelect) {
                updatePreview(catSelect.value);
                catSelect.addEventListener('change', function () {
                    updatePreview(catSelect.value);
                    if (latInput.value && lngInput.value) {
                        setMarker(parseFloat(latInput.value), parseFloat(lngInput.value));
                    }
                });
            }
            var places = @json($places ?? []);
            places.forEach(function(p) {
                if(!p.latitude || !p.longitude) return;
                var lat = parseFloat(p.latitude);
                var lng = parseFloat(p.longitude);
                if(isNaN(lat) || isNaN(lng)) return;

                var markerExist = L.marker([lat, lng], { icon: getCategoryIcon(p.category) })
                .bindPopup(`<div class="text-sm">
                    ${p.image ? `<img src="/storage/${p.image}" alt="Foto ${p.name}" class="w-44 rounded mb-2 shadow">` : ""}
                    <p class="font-semibold text-gray-800">${p.name || '-'}</p>
                    <p class="text-gray-600">${p.address || '-'}</p>
                    <div class="mt-1 inline-flex rounded bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700">${(p.category || 'lainnya').toUpperCase()}</div>
                </div>`);
                markerExist.addTo(map);
            });
        });
    </script>
</x-layout>
