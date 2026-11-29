@extends('layouts.user.template')

@section('content')
<style>
    .face-viewport-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #0f172a;
        border-radius: 0.875rem;
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.12);
    }

    @media (max-width: 575.98px) {
        .face-viewport-wrap {
            aspect-ratio: 3 / 4;
            max-height: 48vh;
        }
    }

    .face-viewport-wrap video,
    .face-viewport-wrap canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scaleX(-1);
    }

    .face-reticle {
        position: absolute;
        inset: 14% 22%;
        pointer-events: none;
        border-radius: 1rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .face-reticle::before,
    .face-reticle::after {
        content: '';
        position: absolute;
        width: 28px;
        height: 28px;
        border-color: rgba(255, 255, 255, 0.75);
        border-style: solid;
    }

    .face-reticle::before {
        top: 0;
        left: 0;
        border-width: 3px 0 0 3px;
        border-top-left-radius: 10px;
    }

    .face-reticle::after {
        bottom: 0;
        right: 0;
        border-width: 0 3px 3px 0;
        border-bottom-right-radius: 10px;
    }

    .face-reticle.is-matched::before,
    .face-reticle.is-matched::after {
        border-color: #10b981;
    }

    .face-reticle.is-mismatch::before,
    .face-reticle.is-mismatch::after {
        border-color: #ef4444;
    }

    @keyframes faceScanLine {
        0%, 100% { transform: translateY(0%); opacity: 0.35; }
        50% { transform: translateY(210px); opacity: 0.9; }
    }

    .face-scan-line {
        position: absolute;
        left: 6%;
        right: 6%;
        top: 8px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #38bdf8, transparent);
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.85);
        animation: faceScanLine 2.4s ease-in-out infinite;
        will-change: transform, opacity;
        pointer-events: none;
    }

    @keyframes pulseDot {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.35); opacity: 0.55; }
    }

    .status-pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        animation: pulseDot 1.6s ease-in-out infinite;
        will-change: transform, opacity;
    }

    .face-status-pill {
        position: absolute;
        left: 50%;
        bottom: 14px;
        transform: translateX(-50%);
        z-index: 5;
        padding: 0.45rem 0.95rem;
        border-radius: 999px;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #fff;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(6px);
        white-space: nowrap;
        max-width: 92%;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .face-status-pill.is-matched {
        background: rgba(16, 185, 129, 0.92);
    }

    .face-status-pill.is-mismatch {
        background: rgba(239, 68, 68, 0.92);
    }

    .attendance-thumb {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
    }

    @media (prefers-reduced-motion: reduce) {
        .face-reticle {
            transition: none;
        }
    }
</style>

@php
    $user = Auth::user();
    $hasFaceRegistered = !empty($user->face_descriptor);
    $today = \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m-d');
    $todayRecord = $absensi->firstWhere('tanggal_absen', $today);
    $canCheckIn = is_null($todayRecord);
    $canCheckOut = $todayRecord && is_null($todayRecord->jam_keluar) && $todayRecord->status !== 'sakit';
@endphp

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Camera Scanner Card -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">Absensi Wajah</h5>
                        <p class="text-sm text-muted mb-0">Posisikan wajah Anda di tengah bingkai kamera</p>
                    </div>
                    <span class="badge {{ $hasFaceRegistered ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ $hasFaceRegistered ? 'Wajah Terdaftar' : 'Belum Registrasi Wajah' }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="face-viewport-wrap">
                        <div id="cameraSkeleton" class="skeuo-skeleton position-absolute w-100 h-100" style="z-index: 3; border-radius: 0.875rem; background: #1e293b;"></div>
                        <video id="faceVideo" autoplay muted playsinline></video>
                        <canvas id="faceOverlay"></canvas>
                        <div id="faceReticle" class="face-reticle">
                            <div id="faceScanLine" class="face-scan-line d-none"></div>
                        </div>
                        <div id="faceStatusPill" class="face-status-pill">Menyiapkan kamera &amp; model AI...</div>
                    </div>
                    <canvas id="captureCanvas" class="d-none"></canvas>
                </div>
            </div>
        </div>

        <!-- Action Controls & Status Card -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white pb-0">
                    <h5 class="mb-0 fw-bold text-dark">Kontrol Kehadiran</h5>
                    <p class="text-sm text-muted mb-0">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                    <div>
                        <!-- Enrolled Face Info -->
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light mb-2">
                            @if ($user->face_photo)
                                <img src="{{ asset('uploads/' . $user->face_photo) }}" alt="Foto Wajah Terdaftar" class="attendance-thumb">
                            @else
                                <div class="attendance-thumb d-flex align-items-center justify-content-center bg-white text-muted">
                                    <i class="bx bx-user fs-4"></i>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-dark">{{ $user->nama_pegawai }}</div>
                                <small class="text-muted">
                                    {{ $hasFaceRegistered ? 'Data biometrik wajah siap digunakan' : 'Daftarkan wajah Anda sebelum absen' }}
                                </small>
                            </div>
                        </div>

                        <!-- Live GPS Geofence Status -->
                        <div id="locationStatusBox" class="d-flex align-items-center justify-content-between gap-2 p-3 rounded-3 border bg-light mb-3">
                            <div>
                                <div class="fw-semibold text-dark text-sm d-flex align-items-center gap-2">
                                    <span id="locationPulseDot" class="status-pulse-dot bg-secondary"></span>
                                    <span>Status Lokasi Kantor</span>
                                </div>
                                <small id="locationStatusText" class="text-muted">Mendeteksi lokasi GPS Anda...</small>
                            </div>
                            <button type="button" id="btnRefreshLocation" class="btn btn-sm btn-outline-secondary cursor-pointer" aria-label="Perbarui Lokasi">
                                <i class="bx bx-refresh"></i>
                            </button>
                        </div>

                        <!-- Primary Attendance Buttons -->
                        <div class="d-grid gap-2">
                            @if (!$hasFaceRegistered)
                                <button type="button" id="btnRegisterFace" class="btn btn-primary py-2 cursor-pointer" disabled>
                                    <i class="bx bx-face me-1"></i> Daftarkan Wajah Saya
                                </button>
                                <label class="btn btn-outline-primary py-2 mb-0 cursor-pointer">
                                    <i class="bx bx-upload me-1"></i> Atau Upload Foto Wajah
                                    <input type="file" id="userFaceUploadInput" accept="image/*" class="d-none">
                                </label>
                            @else
                                @if ($canCheckIn)
                                    <button type="button" id="btnAbsenMasuk" class="btn btn-primary py-2 cursor-pointer" disabled>
                                        <i class="bx bx-log-in-circle me-1"></i> Scan Wajah &amp; Absen Masuk
                                    </button>
                                @elseif ($canCheckOut)
                                    <button type="button" id="btnAbsenPulang" data-absen-id="{{ $todayRecord->id }}" class="btn btn-warning text-dark fw-semibold py-2 cursor-pointer" disabled>
                                        <i class="bx bx-log-out-circle me-1"></i> Scan Wajah &amp; Absen Pulang
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary py-2" disabled>
                                        <i class="bx bx-check-circle me-1"></i> Absensi Hari Ini Selesai
                                    </button>
                                @endif

                                <button type="button" id="btnRegisterFace" class="btn btn-outline-primary btn-sm py-2 cursor-pointer" disabled>
                                    <i class="bx bx-refresh me-1"></i> Perbarui Data Wajah
                                </button>
                            @endif

                            <button type="button" id="btnRetryCamera" class="btn btn-outline-secondary btn-sm py-2 d-none cursor-pointer">
                                <i class="bx bx-video me-1"></i> Coba Aktifkan Kamera Lagi
                            </button>

                            <button type="button" class="btn btn-outline-danger py-2 cursor-pointer" data-bs-toggle="modal" data-bs-target="#sickLeaveModal">
                                <i class="bx bx-plus-medical me-1"></i> Absen Sakit (Upload Surat)
                            </button>
                        </div>
                    </div>

                    <div class="alert alert-light border mb-0 text-sm text-muted">
                        <strong>Tips:</strong> Pastikan pencahayaan cukup, lepas masker/kacamata hitam, dan hadap langsung ke kamera saat tombol aktif.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance List Table -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold text-dark">Riwayat Absensi Hari Ini</h6>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Pegawai</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Metode</th>
                        <th>Jarak Kantor</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensi as $data)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($data->photo)
                                    <img src="{{ asset('uploads/' . $data->photo) }}" alt="Foto Absensi" class="attendance-thumb">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $data->user->nama_pegawai }}</td>
                            <td>{{ \Carbon\Carbon::parse($data->tanggal_absen)->translatedFormat('d F Y') }}</td>
                            <td>
                                @if ($data->status === 'sakit')
                                    <span class="badge bg-danger">Sakit</span>
                                @else
                                    {{ $data->jam_masuk ? \Carbon\Carbon::parse($data->jam_masuk)->format('H.i') : 'Belum Absen Masuk' }}
                                @endif
                            </td>
                            <td>
                                @if ($data->status === 'sakit')
                                    <span class="badge bg-danger">Sakit</span>
                                @else
                                    {{ $data->jam_keluar ? \Carbon\Carbon::parse($data->jam_keluar)->format('H.i') : 'Belum Absen Pulang' }}
                                @endif
                            </td>
                            <td>
                                @if ($data->metode_absen === 'face_recognition')
                                    <span class="badge bg-success">Wajah</span>
                                @else
                                    <span class="badge bg-secondary">Manual</span>
                                @endif
                            </td>
                            <td>
                                {{ !is_null($data->distance_meters) ? round($data->distance_meters) . ' m' : '-' }}
                            </td>
                            <td>{{ $data->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data absensi hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Absen Sakit Modal -->
<div class="modal fade" id="sickLeaveModal" tabindex="-1" aria-labelledby="sickLeaveModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sickLeaveModalLabel">Upload Surat Izin Sakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('welcome.absenSakit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="foto" class="form-label">Upload File Surat Sakit</label>
                        <input type="file" class="form-control" id="foto" name="foto" required accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Keterangan (Opsional)</label>
                        <input type="text" class="form-control" id="note" name="note" placeholder="Contoh: Demam / Istirahat">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/';
    const MATCH_THRESHOLD = 0.55;

    const video = document.getElementById('faceVideo');
    const overlay = document.getElementById('faceOverlay');
    const captureCanvas = document.getElementById('captureCanvas');
    const statusPill = document.getElementById('faceStatusPill');
    const reticle = document.getElementById('faceReticle');

    const btnRegister = document.getElementById('btnRegisterFace');
    const btnMasuk = document.getElementById('btnAbsenMasuk');
    const btnPulang = document.getElementById('btnAbsenPulang');

    const hasRegistered = @json($hasFaceRegistered);
    const storedDescriptorRaw = @json($user->face_descriptor ? json_decode($user->face_descriptor) : null);
    const storedDescriptor = storedDescriptorRaw ? new Float32Array(storedDescriptorRaw) : null;
    const officeSetting = @json($officeSetting);

    const locationStatusBox = document.getElementById('locationStatusBox');
    const locationStatusText = document.getElementById('locationStatusText');
    const btnRefreshLocation = document.getElementById('btnRefreshLocation');

    let latestDescriptor = null;
    let isMatched = false;
    let isSubmitting = false;
    let currentLat = null;
    let currentLng = null;
    let isLocationValid = false;

    function haversineMeters(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const toRad = (deg) => (deg * Math.PI) / 180;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function updateLocationUI(text, valid) {
        locationStatusText.textContent = text;
        const pulseDot = document.getElementById('locationPulseDot');
        locationStatusBox.classList.remove('border-success', 'border-danger', 'bg-light');
        if (valid === true) {
            locationStatusBox.classList.add('border-success', 'bg-light');
            locationStatusText.className = 'text-success fw-semibold';
            if (pulseDot) pulseDot.className = 'status-pulse-dot bg-success';
        } else if (valid === false) {
            locationStatusBox.classList.add('border-danger', 'bg-light');
            locationStatusText.className = 'text-danger fw-semibold';
            if (pulseDot) pulseDot.className = 'status-pulse-dot bg-danger';
        } else {
            locationStatusBox.classList.add('bg-light');
            locationStatusText.className = 'text-muted';
            if (pulseDot) pulseDot.className = 'status-pulse-dot bg-secondary';
        }
    }

    function checkLocation() {
        if (!officeSetting) {
            isLocationValid = false;
            updateLocationUI('Lokasi kantor belum diatur oleh Admin.', false);
            updateButtons();
            return;
        }
        if (!window.isSecureContext) {
            isLocationValid = false;
            updateLocationUI('GPS diblokir di HTTP (.test). Buka lewat https:// atau localhost.', false);
            updateButtons();
            return;
        }
        if (!navigator.geolocation) {
            isLocationValid = false;
            updateLocationUI('Browser tidak mendukung GPS/Geolocation.', false);
            updateButtons();
            return;
        }

        updateLocationUI('Mendeteksi lokasi GPS Anda...', null);
        const onSuccess = (pos) => {
            currentLat = pos.coords.latitude;
            currentLng = pos.coords.longitude;
            const dist = Math.round(haversineMeters(
                parseFloat(officeSetting.latitude),
                parseFloat(officeSetting.longitude),
                currentLat,
                currentLng
            ));
            const maxRadius = parseInt(officeSetting.radius_meters, 10);
            if (dist <= maxRadius) {
                isLocationValid = true;
                updateLocationUI(`Di dalam area ${officeSetting.nama_kantor} (${dist} m / maks ${maxRadius} m)`, true);
            } else {
                isLocationValid = false;
                updateLocationUI(`Di luar area kantor (${dist} m / maks ${maxRadius} m) — absen ditolak`, false);
            }
            updateButtons();
        };
        const onError = () => {
            isLocationValid = false;
            updateLocationUI('Izin lokasi ditolak atau GPS tidak aktif.', false);
            updateButtons();
        };

        navigator.geolocation.getCurrentPosition(
            onSuccess,
            () => navigator.geolocation.getCurrentPosition(onSuccess, onError, { enableHighAccuracy: false, timeout: 8000, maximumAge: 60000 }),
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
        );
    }

    if (btnRefreshLocation) {
        btnRefreshLocation.addEventListener('click', checkLocation);
    }
    checkLocation();

    function setStatus(text, state = 'neutral') {
        statusPill.textContent = text;
        statusPill.classList.remove('is-matched', 'is-mismatch');
        reticle.classList.remove('is-matched', 'is-mismatch');
        if (state === 'matched') {
            statusPill.classList.add('is-matched');
            reticle.classList.add('is-matched');
        } else if (state === 'mismatch') {
            statusPill.classList.add('is-mismatch');
            reticle.classList.add('is-mismatch');
        }
    }

    function updateButtons() {
        const hasFace = latestDescriptor !== null;
        if (btnRegister) btnRegister.disabled = !hasFace || isSubmitting;
        if (btnMasuk) btnMasuk.disabled = !(hasFace && isMatched && isLocationValid) || isSubmitting;
        if (btnPulang) btnPulang.disabled = !(hasFace && isMatched && isLocationValid) || isSubmitting;
    }

    function captureSnapshot() {
        captureCanvas.width = video.videoWidth || 640;
        captureCanvas.height = video.videoHeight || 480;
        const ctx = captureCanvas.getContext('2d');
        ctx.drawImage(video, 0, 0, captureCanvas.width, captureCanvas.height);
        return captureCanvas.toDataURL('image/jpeg', 0.85);
    }

    async function sendFaceAction(url, method = 'POST', requireLocation = true) {
        if (!latestDescriptor || isSubmitting) return;
        if (requireLocation && (!isLocationValid || currentLat === null || currentLng === null)) {
            Swal.fire({
                icon: 'warning',
                title: 'Lokasi Di Luar Area Kantor',
                text: 'Pastikan GPS aktif dan Anda berada di dalam radius area kantor.',
            });
            return;
        }
        isSubmitting = true;
        updateButtons();

        try {
            const payload = {
                face_descriptor: JSON.stringify(Array.from(latestDescriptor)),
                photo_base64: captureSnapshot(),
            };
            if (requireLocation) {
                payload.latitude = currentLat;
                payload.longitude = currentLng;
            }

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify(payload),
            });

            const data = await response.json();
            if (response.ok && data.success) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: data.message,
                });
                window.location.reload();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message || 'Terjadi kesalahan saat memproses absensi.',
                });
            }
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Koneksi Bermasalah',
                text: 'Tidak dapat menghubungi server.',
            });
        } finally {
            isSubmitting = false;
            updateButtons();
        }
    }

    if (btnRegister) {
        btnRegister.addEventListener('click', () => {
            sendFaceAction('{{ route('welcome.face.register') }}', 'POST', false);
        });
    }

    if (btnMasuk) {
        btnMasuk.addEventListener('click', () => {
            sendFaceAction('{{ route('welcome.store') }}', 'POST');
        });
    }

    if (btnPulang) {
        btnPulang.addEventListener('click', () => {
            const absenId = btnPulang.getAttribute('data-absen-id');
            const url = '{{ route('welcome.update', ':id') }}'.replace(':id', absenId);
            sendFaceAction(url, 'PUT');
        });
    }

    let modelsLoaded = false;
    let detectLoop = null;
    const btnRetryCamera = document.getElementById('btnRetryCamera');
    const userFaceUploadInput = document.getElementById('userFaceUploadInput');

    async function ensureModelsLoaded() {
        if (modelsLoaded) return;
        setStatus('Memuat model pengenalan wajah...');
        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
            faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
            faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
        ]);
        modelsLoaded = true;
    }

    async function startCamera() {
        if (btnRetryCamera) btnRetryCamera.classList.add('d-none');

        if (!window.isSecureContext) {
            setStatus('Kamera butuh HTTPS atau localhost', 'mismatch');
            if (btnRetryCamera) btnRetryCamera.classList.remove('d-none');
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            setStatus('Browser tidak mendukung akses kamera', 'mismatch');
            return;
        }

        try {
            await ensureModelsLoaded();
            setStatus('Mengaktifkan kamera...');

            let stream;
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                    audio: false,
                });
            } catch (constraintErr) {
                stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            }

            video.srcObject = stream;
            await video.play().catch(() => {});
            document.getElementById('cameraSkeleton')?.classList.add('d-none');
            document.getElementById('faceScanLine')?.classList.remove('d-none');

            if (detectLoop) clearInterval(detectLoop);
            detectLoop = setInterval(async () => {
                if (video.paused || video.ended || isSubmitting || !video.videoWidth) return;

                const detection = await faceapi
                    .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.5 }))
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                const ctx = overlay.getContext('2d');
                ctx.clearRect(0, 0, overlay.width, overlay.height);

                if (!detection) {
                    latestDescriptor = null;
                    isMatched = false;
                    setStatus('Mencari wajah di kamera...');
                    updateButtons();
                    return;
                }

                latestDescriptor = detection.descriptor;

                if (!hasRegistered || !storedDescriptor) {
                    isMatched = false;
                    setStatus('Wajah terdeteksi — siap didaftarkan', 'matched');
                    updateButtons();
                    return;
                }

                const distance = faceapi.euclideanDistance(storedDescriptor, latestDescriptor);
                const similarity = Math.max(0, Math.round((1 - distance) * 100));

                if (distance <= MATCH_THRESHOLD) {
                    isMatched = true;
                    setStatus(`Wajah cocok (${similarity}%) — silakan absen`, 'matched');
                } else {
                    isMatched = false;
                    setStatus(`Wajah tidak cocok (${similarity}%)`, 'mismatch');
                }
                updateButtons();
            }, 350);
        } catch (error) {
            console.error('Camera error:', error);
            document.getElementById('cameraSkeleton')?.classList.add('d-none');
            document.getElementById('faceScanLine')?.classList.add('d-none');
            if (btnRetryCamera) btnRetryCamera.classList.remove('d-none');
            const errMap = {
                NotAllowedError: 'Izin kamera ditolak — izinkan di ikon gembok/kamera browser',
                PermissionDeniedError: 'Izin kamera ditolak — izinkan di browser',
                NotFoundError: 'Kamera tidak ditemukan di perangkat ini',
                DevicesNotFoundError: 'Kamera tidak ditemukan di perangkat ini',
                NotReadableError: 'Kamera sedang dipakai aplikasi lain (tutup Zoom/Meet/Kamera)',
                TrackStartError: 'Kamera gagal dijalankan (sedang dipakai aplikasi lain)',
            };
            setStatus(errMap[error.name] || `Kamera gagal (${error.name || 'Error'})`, 'mismatch');
        }
    }

    if (btnRetryCamera) {
        btnRetryCamera.addEventListener('click', startCamera);
    }

    if (userFaceUploadInput) {
        userFaceUploadInput.addEventListener('change', async (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            try {
                await ensureModelsLoaded();
                setStatus('Memproses foto wajah...');
                const imgUrl = URL.createObjectURL(file);
                const img = new Image();
                img.onload = async () => {
                    const scale = Math.min(1, 640 / Math.max(img.width, img.height));
                    captureCanvas.width = Math.round(img.width * scale);
                    captureCanvas.height = Math.round(img.height * scale);
                    captureCanvas.getContext('2d').drawImage(img, 0, 0, captureCanvas.width, captureCanvas.height);
                    URL.revokeObjectURL(imgUrl);

                    const detection = await faceapi
                        .detectSingleFace(captureCanvas, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.45 }))
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    if (!detection) {
                        setStatus('Wajah tidak terdeteksi di foto', 'mismatch');
                        Swal.fire('Gagal', 'Wajah tidak terdeteksi pada foto tersebut. Gunakan foto yang jelas dan menghadap depan.', 'error');
                        return;
                    }

                    latestDescriptor = detection.descriptor;
                    const base64 = captureCanvas.toDataURL('image/jpeg', 0.85);
                    const res = await fetch('{{ route('welcome.face.register') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            face_descriptor: JSON.stringify(Array.from(latestDescriptor)),
                            photo_base64: base64,
                        }),
                    });
                    const data = await res.json();
                    if (res.ok && data.success) {
                        await Swal.fire('Berhasil', data.message, 'success');
                        window.location.reload();
                    } else {
                        Swal.fire('Gagal', data.message || 'Gagal mendaftarkan wajah.', 'error');
                    }
                };
                img.src = imgUrl;
            } catch (err) {
                Swal.fire('Error', 'Gagal memproses foto wajah.', 'error');
            }
        });
    }

    startCamera();

    @if (session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil', text: '{{ session('success') }}' });
    @endif
    @if (session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal', text: '{{ session('error') }}' });
    @endif
});
</script>
@endsection
