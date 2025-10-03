<x-layout>
    <x-slot:title>Peta Lokasi Sekitar Kampus</x-slot:title>

    <div class="max-w-7xl mx-auto px-4 py-6">
        <header class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-blue-800 text-balance">Peta Lokasi Sekitar Kampus</h1>
            @auth
                @if($condition = Auth::user()->isAdmin())
                <!-- Hanya tampilkan tombol jika user adalah admin -->
                    <a
                        href="{{ route('places.create') }}"
                        class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        aria-label="Tambah Lokasi Baru"
                        >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6"/>
                        </svg>
                        <span>Tambah Lokasi</span>
                    </a>
                @endif
            @endauth
        </header>

        <div class="mb-4 grid gap-3 md:grid-cols-3">
            <div class="md:col-span-2">
                <label for="searchQuery" class="sr-only">Cari Lokasi</label>
                <input
                    id="searchQuery"
                    type="text"
                    placeholder="Cari nama atau alamat..."
                    class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label for="categoryFilter" class="sr-only">Filter Kategori</label>
                    <select
                        id="categoryFilter"
                        class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-gray-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">Semua Kategori</option>
                        <option value="makan">Makan</option>
                        <option value="cukur">Cukur</option>
                        <option value="toko">Toko</option>
                        <option value="kampus">Kampus</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <button
                    id="resetFilter"
                    class="rounded-md bg-gray-200 px-3 py-2 text-sm text-gray-700 shadow hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400"
                >Reset</button>
            </div>
        </div>

        <div class="mb-4 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <p class="font-medium">Informasi</p>
            <p class="text-pretty">Klik marker untuk melihat detail lokasi. Total lokasi: <span class="font-semibold">{{ count($places ?? []) }}</span>.</p>
        </div>

        <div class="rounded-lg border border-blue-100 bg-white shadow">
            <div id="map" class="h-[600px] w-full rounded-lg"></div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Data dari Laravel
            var places = @json($places ?? []);
            // Normalisasi kategori ke lowercase
            places = (places || []).map(function (p) {
                return Object.assign({ category: (p.category || 'lainnya').toLowerCase() }, p);
            });

            // Default center (misalnya area kampus)
            var defaultCenter = [-6.231533493756624, 106.86426917399017];
            var map = L.map('map', {
                scrollWheelZoom: true,
                zoomControl: true,
            }).setView(defaultCenter, 14);

            // Tile OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Ikon per kategori
            function getCategoryIcon(category) {
                var config = {
                    makan:  { bg: '#2563eb', label: 'M' }, // biru
                    cukur:  { bg: '#14b8a6', label: 'C' }, // teal
                    toko:   { bg: '#f59e0b', label: 'T' }, // amber
                    kampus: { bg: '#10b981', label: 'K' }, // hijau
                    lainnya:{ bg: '#6b7280', label: 'L' }, // abu
                };
                var c = config[category] || config.lainnya;
                return L.divIcon({
                    html: `<div style="width:28px;height:28px;display:flex;align-items:center;justify-content:center;border-radius:9999px;background:${c.bg};color:#fff;font-weight:700;font-size:12px;box-shadow:0 2px 6px rgba(0,0,0,0.25);border:2px solid rgba(255,255,255,0.9)">${c.label}</div>`,
                    className: 'custom-cat-icon',
                    iconSize: [28, 28],
                    iconAnchor: [14, 28],
                    popupAnchor: [0, -28],
                });
            }

            // Layer marker
            var markersLayer = L.layerGroup().addTo(map);

            function renderMarkers(list) {
                markersLayer.clearLayers();
                var bounds = [];
                (list || []).forEach(function(place) {
                    var lat = parseFloat(place.latitude);
                    var lng = parseFloat(place.longitude);
                    if (isNaN(lat) || isNaN(lng)) return;

                    var popupContent = `
                        <div class="text-sm">
                            ${place.image ? `<img src="/storage/${place.image}" alt="Foto ${place.name}" class="w-44 rounded mb-2 shadow">` : ""}
                            <p class="font-semibold text-gray-800">${place.name ?? '-'}</p>
                            <p class="text-gray-600">${place.address ?? '-'}</p>
                            <div class="mt-1 inline-flex rounded bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700">${(place.category || 'lainnya').toUpperCase()}</div>
                        </div>
                    `;

                    var marker = L.marker([lat, lng], { icon: getCategoryIcon(place.category) })
                        .bindPopup(popupContent);

                    marker.addTo(markersLayer);
                    bounds.push([lat, lng]);
                });

                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [24, 24] });
                } else {
                    map.setView(defaultCenter, 14);
                }
            }

            // Filter state + event
            var searchInput = document.getElementById('searchQuery');
            var categorySelect = document.getElementById('categoryFilter');
            var resetBtn = document.getElementById('resetFilter');

            function applyFilters() {
                var q = (searchInput?.value || '').trim().toLowerCase();
                var cat = (categorySelect?.value || '').toLowerCase();

                var filtered = places.filter(function (p) {
                    var matchesQuery = true;
                    if (q) {
                        var text = ((p.name || '') + ' ' + (p.address || '') + ' ' + (p.category || '')).toLowerCase();
                        matchesQuery = text.indexOf(q) !== -1;
                    }
                    var matchesCat = true;
                    if (cat) {
                        matchesCat = (p.category === cat);
                    }
                    return matchesQuery && matchesCat;
                });

                renderMarkers(filtered);
            }

            // Events
            if (searchInput) searchInput.addEventListener('input', applyFilters);
            if (categorySelect) categorySelect.addEventListener('change', applyFilters);
            if (resetBtn) resetBtn.addEventListener('click', function () {
                searchInput.value = '';
                categorySelect.value = '';
                applyFilters();
            });

            // Render awal
            applyFilters();
        });
    </script>
</x-layout>
