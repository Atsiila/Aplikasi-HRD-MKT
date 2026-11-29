@extends('layouts.admin.template')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .kantor-map-box {
            width: 100%;
            height: 280px;
            border-radius: 0.625rem;
            border: 1px solid #d9dee3;
            z-index: 1;
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Menu Master /</span> Lokasi Kantor</h4>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">Daftar Lokasi Kantor</h5>
                    <small class="text-muted">Titik koordinat &amp; radius di sini digunakan sebagai patokan absensi pegawai.</small>
                </div>
                <button type="button" class="btn btn-primary cursor-pointer" data-bs-toggle="modal" data-bs-target="#addKantorModal">
                    <i class="bx bx-plus me-1"></i> Tambah Lokasi Kantor
                </button>
            </div>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kantor</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Radius</th>
                            <th>Pegawai Ditempatkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kantors as $kantor)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $kantor->nama_kantor }}</td>
                                <td>{{ $kantor->latitude }}</td>
                                <td>{{ $kantor->longitude }}</td>
                                <td><span class="badge bg-label-info">{{ $kantor->radius_meters }} m</span></td>
                                <td>{{ $kantor->users_count }} Pegawai</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning cursor-pointer"
                                        onclick="openEditKantor({{ $kantor->id }}, @js($kantor->nama_kantor), {{ $kantor->latitude }}, {{ $kantor->longitude }}, {{ $kantor->radius_meters }})">
                                        <i class="bx bx-edit-alt"></i> Edit
                                    </button>
                                    <form action="{{ route('lokasi-kantor.destroy', $kantor->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus lokasi kantor {{ $kantor->nama_kantor }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger cursor-pointer">
                                            <i class="bx bx-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada lokasi kantor. Klik "Tambah Lokasi Kantor" untuk menambahkan patokan absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Lokasi Kantor -->
    <div class="modal fade" id="addKantorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('lokasi-kantor.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Lokasi Kantor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="add_nama_kantor">Nama Kantor</label>
                            <input type="text" class="form-control" id="add_nama_kantor" name="nama_kantor"
                                placeholder="Contoh: Kantor Pusat Jakarta" required>
                        </div>

                        <div class="d-flex gap-2 mb-2 flex-wrap">
                            <div class="input-group input-group-sm flex-grow-1">
                                <input type="text" class="form-control" id="add_search_map"
                                    placeholder="Cari alamat / nama tempat (misal: Monas Jakarta)...">
                                <button type="button" class="btn btn-outline-secondary cursor-pointer"
                                    onclick="searchAddressOnMap('add')">Cari di Peta</button>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary cursor-pointer"
                                onclick="fillCurrentLocation('add')">
                                <i class="bx bx-current-location me-1"></i> Lokasi Saya Saat Ini
                            </button>
                        </div>

                        <div id="addKantorMap" class="kantor-map-box mb-2"></div>
                        <small class="text-muted d-block mb-3">Klik atau geser pin biru pada peta untuk menentukan titik kantor.</small>

                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" for="add_latitude">Latitude</label>
                                <input type="number" step="any" class="form-control" id="add_latitude" name="latitude"
                                    value="-6.2000000" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="add_longitude">Longitude</label>
                                <input type="number" step="any" class="form-control" id="add_longitude" name="longitude"
                                    value="106.8166660" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="add_radius">Radius Maksimal (Meter)</label>
                                <input type="number" min="10" max="10000" class="form-control" id="add_radius"
                                    name="radius_meters" value="100" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Lokasi Kantor -->
    <div class="modal fade" id="editKantorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="editKantorForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Lokasi Kantor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="edit_nama_kantor">Nama Kantor</label>
                            <input type="text" class="form-control" id="edit_nama_kantor" name="nama_kantor" required>
                        </div>

                        <div class="d-flex gap-2 mb-2 flex-wrap">
                            <div class="input-group input-group-sm flex-grow-1">
                                <input type="text" class="form-control" id="edit_search_map"
                                    placeholder="Cari alamat / nama tempat...">
                                <button type="button" class="btn btn-outline-secondary cursor-pointer"
                                    onclick="searchAddressOnMap('edit')">Cari di Peta</button>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary cursor-pointer"
                                onclick="fillCurrentLocation('edit')">
                                <i class="bx bx-current-location me-1"></i> Lokasi Saya Saat Ini
                            </button>
                        </div>

                        <div id="editKantorMap" class="kantor-map-box mb-2"></div>
                        <small class="text-muted d-block mb-3">Klik atau geser pin biru pada peta untuk memperbarui titik kantor.</small>

                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label" for="edit_latitude">Latitude</label>
                                <input type="number" step="any" class="form-control" id="edit_latitude" name="latitude" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="edit_longitude">Longitude</label>
                                <input type="number" step="any" class="form-control" id="edit_longitude" name="longitude" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="edit_radius">Radius Maksimal (Meter)</label>
                                <input type="number" min="10" max="10000" class="form-control" id="edit_radius" name="radius_meters" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const mapInstances = {};

        function initOrUpdateMap(prefix, lat, lng, radius) {
            const containerId = prefix === 'add' ? 'addKantorMap' : 'editKantorMap';
            const latInput = document.getElementById(prefix + '_latitude');
            const lngInput = document.getElementById(prefix + '_longitude');
            const radiusInput = document.getElementById(prefix + '_radius');

            if (!mapInstances[prefix]) {
                const map = L.map(containerId).setView([lat, lng], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                const circle = L.circle([lat, lng], {
                    color: '#0d6efd',
                    fillColor: '#0d6efd',
                    fillOpacity: 0.15,
                    radius: radius
                }).addTo(map);

                function syncFromLatLng(newLat, newLng) {
                    latInput.value = Number(newLat).toFixed(7);
                    lngInput.value = Number(newLng).toFixed(7);
                    marker.setLatLng([newLat, newLng]);
                    circle.setLatLng([newLat, newLng]);
                }

                map.on('click', (e) => syncFromLatLng(e.latlng.lat, e.latlng.lng));
                marker.on('dragend', () => {
                    const pos = marker.getLatLng();
                    syncFromLatLng(pos.lat, pos.lng);
                });

                radiusInput.addEventListener('input', () => {
                    const r = parseInt(radiusInput.value, 10) || 100;
                    circle.setRadius(r);
                });

                [latInput, lngInput].forEach(el => {
                    el.addEventListener('change', () => {
                        const la = parseFloat(latInput.value);
                        const ln = parseFloat(lngInput.value);
                        if (!isNaN(la) && !isNaN(ln)) {
                            marker.setLatLng([la, ln]);
                            circle.setLatLng([la, ln]);
                            map.setView([la, ln], map.getZoom());
                        }
                    });
                });

                mapInstances[prefix] = { map, marker, circle, syncFromLatLng };
            } else {
                const inst = mapInstances[prefix];
                inst.marker.setLatLng([lat, lng]);
                inst.circle.setLatLng([lat, lng]);
                inst.circle.setRadius(radius);
                inst.map.setView([lat, lng], 16);
            }

            setTimeout(() => mapInstances[prefix].map.invalidateSize(), 250);
        }

        document.getElementById('addKantorModal')?.addEventListener('shown.bs.modal', () => {
            const lat = parseFloat(document.getElementById('add_latitude').value) || -6.2000000;
            const lng = parseFloat(document.getElementById('add_longitude').value) || 106.8166660;
            const rad = parseInt(document.getElementById('add_radius').value, 10) || 100;
            initOrUpdateMap('add', lat, lng, rad);
        });

        function openEditKantor(id, nama, lat, lng, radius) {
            document.getElementById('editKantorForm').action = '{{ url('admin/lokasi-kantor') }}/' + id;
            document.getElementById('edit_nama_kantor').value = nama;
            document.getElementById('edit_latitude').value = lat;
            document.getElementById('edit_longitude').value = lng;
            document.getElementById('edit_radius').value = radius;

            const modalEl = document.getElementById('editKantorModal');
            modalEl.addEventListener('shown.bs.modal', function onShown() {
                initOrUpdateMap('edit', parseFloat(lat), parseFloat(lng), parseInt(radius, 10) || 100);
                modalEl.removeEventListener('shown.bs.modal', onShown);
            });
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        async function searchAddressOnMap(prefix) {
            const query = document.getElementById(prefix + '_search_map').value.trim();
            if (!query) return;

            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`);
                const results = await res.json();
                if (Array.isArray(results) && results.length > 0) {
                    const lat = parseFloat(results[0].lat);
                    const lng = parseFloat(results[0].lon);
                    const rad = parseInt(document.getElementById(prefix + '_radius').value, 10) || 100;
                    initOrUpdateMap(prefix, lat, lng, rad);
                    mapInstances[prefix].syncFromLatLng(lat, lng);
                } else {
                    Swal.fire('Tidak Ditemukan', 'Alamat tidak ditemukan di peta. Coba kata kunci lain atau klik langsung di peta.', 'info');
                }
            } catch (e) {
                Swal.fire('Gagal', 'Gagal mencari alamat di peta.', 'error');
            }
        }

        function getBrowserPosition(highAccuracy) {
            return new Promise((resolve, reject) => {
                navigator.geolocation.getCurrentPosition(resolve, reject, {
                    enableHighAccuracy: highAccuracy,
                    timeout: 7000,
                    maximumAge: 60000
                });
            });
        }

        async function fillCurrentLocation(prefix) {
            const rad = parseInt(document.getElementById(prefix + '_radius').value, 10) || 100;

            if (navigator.geolocation && window.isSecureContext) {
                try {
                    const pos = await getBrowserPosition(true).catch(() => getBrowserPosition(false));
                    initOrUpdateMap(prefix, pos.coords.latitude, pos.coords.longitude, rad);
                    mapInstances[prefix].syncFromLatLng(pos.coords.latitude, pos.coords.longitude);
                    Swal.fire('Berhasil', 'Lokasi GPS saat ini berhasil diterapkan ke peta.', 'success');
                    return;
                } catch (err) {}
            }

            try {
                const res = await fetch('{{ route('lokasi-kantor.ip') }}', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (res.ok && data.success) {
                    initOrUpdateMap(prefix, data.latitude, data.longitude, rad);
                    mapInstances[prefix].syncFromLatLng(data.latitude, data.longitude);
                    Swal.fire('Lokasi Perkiraan Diterapkan', 'Silakan geser pin biru di peta ke titik tepat kantor Anda.', 'info');
                    return;
                }
            } catch (e) {}

            Swal.fire('Info', 'Silakan cari nama tempat di kolom pencarian atau klik langsung pada peta.', 'info');
        }
    </script>
@endsection
