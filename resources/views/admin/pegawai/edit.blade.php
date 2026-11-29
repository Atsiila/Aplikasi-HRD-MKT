@extends('layouts.admin.template')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Management Karyawan /</span> <span
                class="text-muted fw-light">Pegawai /</span> Edit</h4>

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Edit pegawai</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Gagal memperbarui data pegawai:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Nama Lengkap</label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control" id="basic-icon-default-fullname"
                                    placeholder="Masukan Nama Lengkap" name="nama_pegawai"
                                    value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Jabatan</label>
                        <div class="col-sm-10">
                            <select name="id_jabatan" class="form-control">
                                <option selected disabled>-- Pilih Jabatan --</option>
                                @foreach ($jabatan as $data)
                                    <option value="{{ $data->id }}"
                                        {{ $data->id == $pegawai->id_jabatan ? 'selected' : '' }}>
                                        {{ $data->nama_jabatan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Jenis Kelamin</label>
                        <div class="col-sm-10">
                            <select name="jenis_kelamin" class="form-control">
                                <option value="" disabled>-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-Laki" {{ $pegawai->jenis_kelamin == 'Laki-Laki' ? 'selected' : '' }}>
                                    Laki-Laki</option>
                                <option value="Perempuan" {{ $pegawai->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Tempat & Tanggal
                            Lahir</label>
                        <div class="col-sm-5">
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control" id="basic-icon-default-fullname"
                                    placeholder="Tempat Lahir" name="tempat_lahir"
                                    value="{{ old('tempat_lahir', $pegawai->tempat_lahir) }}" />
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="input-group input-group-merge">
                                <input type="date" class="form-control" id="basic-icon-default-fullname"
                                    placeholder="Tanggal Lahir" name="tanggal_lahir"
                                    value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir) }}" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Email</label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <input type="email" class="form-control" id="basic-icon-default-fullname"
                                    placeholder="Masukan Email Anda" name="email"
                                    value="{{ old('email', $pegawai->email) }}" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Tanggal Masuk</label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <input type="date" class="form-control" id="basic-icon-default-fullname"
                                    placeholder="Tanggal pegawai" name="tanggal_masuk"
                                    value="{{ old('tanggal_masuk', $pegawai->tanggal_masuk) }}" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Gaji</label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <input type="number" class="form-control" id="basic-icon-default-fullname"
                                    placeholder="Masukan Gaji Awal" name="gaji"
                                    value="{{ old('gaji', $pegawai->gaji) }}" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Status Pegawai</label>
                        <div class="col-sm-10">
                            <select name="status_pegawai" class="form-control">
                                <option selected disabled>-- Pilih Status Pegawai --</option>
                                <option value="1" {{ $pegawai->status_pegawai == 1 ? 'selected' : '' }}>Aktif
                                </option>
                                <option value="0" {{ $pegawai->status_pegawai == 0 ? 'selected' : '' }}>Tidak Aktif
                                </option>
                            </select>
                        </div>
                    </div>
                    <!-- Menambahkan Field Provinsi -->
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="provinsi">Alamat Pegawai</label>
                        <div class="col-sm-10">
                            <select id="provinsi" name="provinsi" class="form-control">
                                <option value="" selected disabled>-- Pilih Provinsi --</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-10 offset-sm-2">
                            <select id="kabupaten" name="kabupaten" class="form-control">
                                <option value="" selected disabled>-- Pilih Kabupaten --</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-10 offset-sm-2">
                            <select id="kecamatan" name="kecamatan" class="form-control">
                                <option value="" selected disabled>-- Pilih Kecamatan --</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-10 offset-sm-2">
                            <select id="kelurahan" name="kelurahan" class="form-control">
                                <option value="" selected disabled>-- Pilih Kelurahan --</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="office_setting_id">Lokasi yang akan ditempatkan</label>
                        <div class="col-sm-10">
                            <select id="office_setting_id" name="office_setting_id" class="form-control">
                                <option value="">-- Pilih Kantor Penempatan --</option>
                                @foreach ($kantors as $kantor)
                                    <option value="{{ $kantor->id }}" {{ old('office_setting_id', $pegawai->office_setting_id) == $kantor->id ? 'selected' : '' }}>
                                        {{ $kantor->nama_kantor }} (Radius {{ $kantor->radius_meters }} m)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @include('admin.pegawai._face_input', ['pegawaiData' => $pegawai])
    
                    <!-- Save Button -->
                    <div class="row justify-content-end">
                        <div class="col-sm-10">
                            <a href="{{ route('pegawai.index') }}" class="btn btn-primary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endsection
    
    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            const provinsiSelect = document.getElementById('provinsi');
            const kabupatenSelect = document.getElementById('kabupaten');
            const kecamatanSelect = document.getElementById('kecamatan');
            const kelurahanSelect = document.getElementById('kelurahan');

            function resetSelect(select, placeholder) {
                select.innerHTML = '';
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = placeholder;
                opt.selected = true;
                opt.disabled = true;
                select.appendChild(opt);
            }

            async function loadOptions(url, select, placeholder, selectedValue = '') {
                resetSelect(select, 'Memuat...');
                select.disabled = true;
                try {
                    const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    const data = await response.json();
                    resetSelect(select, placeholder);
                    if (Array.isArray(data)) {
                        data.forEach(item => {
                            const opt = document.createElement('option');
                            opt.value = item.id;
                            opt.textContent = item.name;
                            select.appendChild(opt);
                        });
                    }
                    if (selectedValue) {
                        select.value = selectedValue;
                    }
                } catch (error) {
                    console.error('Error fetching wilayah:', error);
                    resetSelect(select, 'Gagal memuat data — pilih ulang');
                } finally {
                    select.disabled = false;
                }
            }

            const initialProvinsi = @json((string) $pegawai->provinsi);
            const initialKabupaten = @json((string) $pegawai->kabupaten);
            const initialKecamatan = @json((string) $pegawai->kecamatan);
            const initialKelurahan = @json((string) $pegawai->kelurahan);

            await loadOptions('{{ url('/get-provinsi') }}', provinsiSelect, '-- Pilih Provinsi --', initialProvinsi);
            if (provinsiSelect.value) {
                await loadOptions(`{{ url('/get-kota') }}/${provinsiSelect.value}`, kabupatenSelect, '-- Pilih Kabupaten --', initialKabupaten);
            }
            if (kabupatenSelect.value) {
                await loadOptions(`{{ url('/get-kecamatan') }}/${kabupatenSelect.value}`, kecamatanSelect, '-- Pilih Kecamatan --', initialKecamatan);
            }
            if (kecamatanSelect.value) {
                await loadOptions(`{{ url('/get-kelurahan') }}/${kecamatanSelect.value}`, kelurahanSelect, '-- Pilih Kelurahan --', initialKelurahan);
            }

            provinsiSelect.addEventListener('change', () => {
                resetSelect(kabupatenSelect, '-- Pilih Kabupaten --');
                resetSelect(kecamatanSelect, '-- Pilih Kecamatan --');
                resetSelect(kelurahanSelect, '-- Pilih Kelurahan --');
                if (provinsiSelect.value) {
                    loadOptions(`{{ url('/get-kota') }}/${provinsiSelect.value}`, kabupatenSelect, '-- Pilih Kabupaten --');
                }
            });

            kabupatenSelect.addEventListener('change', () => {
                resetSelect(kecamatanSelect, '-- Pilih Kecamatan --');
                resetSelect(kelurahanSelect, '-- Pilih Kelurahan --');
                if (kabupatenSelect.value) {
                    loadOptions(`{{ url('/get-kecamatan') }}/${kabupatenSelect.value}`, kecamatanSelect, '-- Pilih Kecamatan --');
                }
            });

            kecamatanSelect.addEventListener('change', () => {
                resetSelect(kelurahanSelect, '-- Pilih Kelurahan --');
                if (kecamatanSelect.value) {
                    loadOptions(`{{ url('/get-kelurahan') }}/${kecamatanSelect.value}`, kelurahanSelect, '-- Pilih Kelurahan --');
                }
            });
        });
    </script>
    @endpush