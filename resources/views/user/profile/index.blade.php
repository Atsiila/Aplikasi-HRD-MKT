@extends('layouts.user.template')

@section('content')
    @php
        $user = Auth::user();
        $profileImg = $user->profile_photo
            ? asset('uploads/' . $user->profile_photo)
            : asset('user/assets/img/team-1.jpg');
    @endphp

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('info'))
                    <div class="alert alert-info alert-dismissible fade show mx-4" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mx-4" role="alert">
                        <strong>Gagal memperbarui profil:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Profile Card -->
                <div class="card tilt-card shadow-lg mx-0 mx-md-4 mb-4 card-profile-bottom">
                    <div class="card-body p-3">
                        <div class="row align-items-center justify-content-between g-3">
                            <div class="col-auto d-flex align-items-center gap-3">
                                <div class="avatar avatar-xl position-relative">
                                    <img src="{{ $profileImg }}" alt="Foto Profil"
                                        class="w-100 h-100 border-radius-lg shadow-sm" style="object-fit: cover;">
                                </div>
                                <div>
                                    <h5 class="mb-1 font-weight-bold text-dark">
                                        {{ $user->nama_pegawai }}
                                    </h5>
                                    <p class="mb-0 text-muted font-italic">
                                        {{ $user->jabatan->nama_jabatan ?? 'Jabatan tidak ditemukan' }}
                                    </p>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-primary btn-sm cursor-pointer" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                    <i class="bx bx-edit-alt me-1"></i> Edit Profil &amp; Foto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Foto Wajah Absensi (Terpisah dari Foto Profil) -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-3">
                            @if ($user->face_photo)
                                <img src="{{ asset('uploads/' . $user->face_photo) }}" alt="Foto Wajah Absensi"
                                    class="rounded border" style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted"
                                    style="width: 56px; height: 56px;">
                                    <i class="bx bx-face fs-3"></i>
                                </div>
                            @endif
                            <div>
                                <div class="fw-bold text-dark">Data Wajah Absensi (Terpisah dari Foto Profil)</div>
                                <small class="text-muted">
                                    Status:
                                    @if (!empty($user->face_descriptor))
                                        <span class="badge bg-success">Terdaftar</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Terdaftar</span>
                                    @endif
                                    &mdash; Kantor Penempatan: <strong>{{ $user->officeSetting->nama_kantor ?? 'Default' }}</strong>
                                </small>
                            </div>
                        </div>
                        <a href="{{ route('welcome.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bx bx-camera me-1"></i> Kelola Wajah di Menu Absensi
                        </a>
                    </div>
                </div>

                <!-- Personal Information Card -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header text-center bg-light">
                        <h6 class="text-uppercase text-dark m-0 font-weight-bold">Personal Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Tempat Lahir</p>
                                <p class="text-muted">{{ $user->tempat_lahir ?? '-' }}</p>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Tanggal Lahir</p>
                                <p class="text-muted">
                                    {{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                                </p>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Jenis Kelamin</p>
                                <p class="text-muted">{{ $user->jenis_kelamin ?? '-' }}</p>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Alamat</p>
                                <p class="text-muted">{{ $user->alamat ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employment Details Card -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header text-center bg-light">
                        <h6 class="text-uppercase text-dark m-0 font-weight-bold">Employment Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Tanggal Masuk</p>
                                <p class="text-muted">
                                    {{ $user->tanggal_masuk ? \Carbon\Carbon::parse($user->tanggal_masuk)->translatedFormat('d F Y') : '-' }}
                                </p>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Umur</p>
                                <p class="text-muted">
                                    {{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->age . ' Tahun' : '-' }}
                                </p>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Gaji</p>
                                <p class="text-muted">
                                    {{ $user->gaji ? 'Rp ' . number_format($user->gaji, 0, ',', '.') : 'Belum Ada Gaji' }}
                                </p>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <p class="mb-0 font-weight-bold text-dark">Status Pegawai</p>
                                <p class="text-muted">{{ $user->status_pegawai == 1 ? 'Aktif' : 'Tidak Aktif' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Profil -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProfileModalLabel">Edit Profil Saya</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded bg-light">
                            <img id="editProfileAvatarPreview" src="{{ $profileImg }}" alt="Preview Foto Profil"
                                class="rounded-circle border" style="width: 68px; height: 68px; object-fit: cover;">
                            <div>
                                <label for="profile_photo" class="form-label fw-semibold mb-1">Foto Profil (Bukan untuk Absensi)</label>
                                <input type="file" class="form-control form-control-sm" id="profile_photo" name="profile_photo" accept="image/*">
                                <small class="text-muted">Format JPG/PNG/WEBP, maksimal 2MB.</small>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_pegawai" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai"
                                    value="{{ old('nama_pegawai', $user->nama_pegawai) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                    value="{{ old('tempat_lahir', $user->tempat_lahir) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                    value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-Laki" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2">{{ old('alamat', $user->alamat) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password Baru (Opsional)</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak diubah">
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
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

    <script>
        document.getElementById('profile_photo')?.addEventListener('change', function(e) {
            const file = e.target.files?.[0];
            if (file) {
                document.getElementById('editProfileAvatarPreview').src = URL.createObjectURL(file);
            }
        });
    </script>
@endsection
