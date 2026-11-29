<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Data Wajah (Absensi)</label>
    <div class="col-sm-10">
        <div class="p-3 border rounded bg-light">
            <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
                <img id="pegawaiFacePreview"
                    src="{{ !empty($pegawaiData?->face_photo) ? asset('uploads/' . $pegawaiData->face_photo) : '' }}"
                    alt="Preview Wajah"
                    class="rounded border {{ empty($pegawaiData?->face_photo) ? 'd-none' : '' }}"
                    style="width: 72px; height: 72px; object-fit: cover;">
                <div id="pegawaiFacePlaceholder"
                    class="rounded border bg-white d-flex align-items-center justify-content-center text-muted {{ !empty($pegawaiData?->face_photo) ? 'd-none' : '' }}"
                    style="width: 72px; height: 72px;">
                    <i class="bx bx-face fs-2"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <span id="pegawaiFaceBadge"
                            class="badge {{ !empty($pegawaiData?->face_descriptor) ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ !empty($pegawaiData?->face_descriptor) ? 'Wajah Sudah Terdaftar' : 'Belum Ada Data Wajah' }}
                        </span>
                    </div>
                    <small id="pegawaiFaceHint" class="text-muted d-block">
                        Upload foto wajah yang jelas atau ambil langsung dari kamera agar pegawai bisa langsung absen.
                    </small>
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap align-items-center">
                <label class="btn btn-sm btn-outline-primary mb-0 cursor-pointer">
                    <i class="bx bx-upload me-1"></i> Upload Foto Wajah
                    <input type="file" id="pegawaiFaceFile" accept="image/*" class="d-none">
                </label>
                <button type="button" id="btnTogglePegawaiCam" class="btn btn-sm btn-outline-secondary cursor-pointer">
                    <i class="bx bx-camera me-1"></i> Ambil dari Kamera
                </button>
            </div>

            <div id="pegawaiCamWrap" class="mt-3 d-none">
                <div class="position-relative rounded overflow-hidden bg-dark" style="max-width: 360px; aspect-ratio: 4/3;">
                    <video id="pegawaiCamVideo" autoplay muted playsinline class="w-100 h-100" style="object-fit: cover; transform: scaleX(-1);"></video>
                </div>
                <div class="mt-2 d-flex gap-2">
                    <button type="button" id="btnCapturePegawaiCam" class="btn btn-sm btn-primary cursor-pointer">
                        <i class="bx bx-check me-1"></i> Ambil Foto Wajah
                    </button>
                    <button type="button" id="btnClosePegawaiCam" class="btn btn-sm btn-outline-danger cursor-pointer">
                        Tutup Kamera
                    </button>
                </div>
            </div>

            <canvas id="pegawaiFaceCanvas" class="d-none"></canvas>
            <input type="hidden" name="face_descriptor" id="pegawaiFaceDescriptor">
            <input type="hidden" name="face_photo_base64" id="pegawaiFacePhotoBase64">
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/';
    let faceModelsReady = false;
    let camStream = null;

    const badge = document.getElementById('pegawaiFaceBadge');
    const hint = document.getElementById('pegawaiFaceHint');
    const preview = document.getElementById('pegawaiFacePreview');
    const placeholder = document.getElementById('pegawaiFacePlaceholder');
    const descInput = document.getElementById('pegawaiFaceDescriptor');
    const photoInput = document.getElementById('pegawaiFacePhotoBase64');
    const fileInput = document.getElementById('pegawaiFaceFile');
    const camWrap = document.getElementById('pegawaiCamWrap');
    const video = document.getElementById('pegawaiCamVideo');
    const canvas = document.getElementById('pegawaiFaceCanvas');

    function setFaceState(text, type, imgSrc = null) {
        badge.textContent = text;
        badge.className = 'badge ' + (type === 'ok' ? 'bg-success' : type === 'err' ? 'bg-danger' : 'bg-info');
        if (imgSrc) {
            preview.src = imgSrc;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');
        }
    }

    async function ensureFaceModels() {
        if (faceModelsReady) return;
        setFaceState('Memuat model AI wajah...', 'info');
        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
            faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
            faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
        ]);
        faceModelsReady = true;
    }

    async function extractFaceFromElement(mediaEl, base64Data) {
        await ensureFaceModels();
        setFaceState('Mendeteksi wajah...', 'info');
        const detection = await faceapi
            .detectSingleFace(mediaEl, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.45 }))
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!detection) {
            descInput.value = '';
            photoInput.value = '';
            setFaceState('Wajah tidak terdeteksi — coba foto lain', 'err');
            hint.textContent = 'Pastikan wajah menghadap ke depan, terang, dan tidak tertutup.';
            return false;
        }

        descInput.value = JSON.stringify(Array.from(detection.descriptor));
        photoInput.value = base64Data;
        setFaceState('Wajah terdeteksi & siap disimpan', 'ok', base64Data);
        hint.textContent = 'Data biometrik wajah siap disimpan bersama data pegawai.';
        return true;
    }

    fileInput?.addEventListener('change', async (e) => {
        const file = e.target.files?.[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = async (ev) => {
            const img = new Image();
            img.onload = async () => {
                // Resize to max 640px for fast processing & compact storage
                const scale = Math.min(1, 640 / Math.max(img.width, img.height));
                canvas.width = Math.round(img.width * scale);
                canvas.height = Math.round(img.height * scale);
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                const resizedBase64 = canvas.toDataURL('image/jpeg', 0.85);
                await extractFaceFromElement(canvas, resizedBase64);
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    function stopCam() {
        if (camStream) {
            camStream.getTracks().forEach(t => t.stop());
            camStream = null;
        }
        camWrap.classList.add('d-none');
    }

    document.getElementById('btnTogglePegawaiCam')?.addEventListener('click', async () => {
        if (camStream) {
            stopCam();
            return;
        }
        try {
            await ensureFaceModels();
            camStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }, audio: false });
            video.srcObject = camStream;
            camWrap.classList.remove('d-none');
        } catch (err) {
            setFaceState('Kamera tidak tersedia / diblokir', 'err');
        }
    });

    document.getElementById('btnClosePegawaiCam')?.addEventListener('click', stopCam);

    document.getElementById('btnCapturePegawaiCam')?.addEventListener('click', async () => {
        if (!video.videoWidth) return;
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        const snapBase64 = canvas.toDataURL('image/jpeg', 0.85);
        const ok = await extractFaceFromElement(canvas, snapBase64);
        if (ok) stopCam();
    });
});
</script>
