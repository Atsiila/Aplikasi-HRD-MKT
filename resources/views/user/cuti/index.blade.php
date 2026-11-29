@extends('layouts.user.template')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0 fw-bold text-dark">Pengajuan Cuti</h5>
                            <small class="text-muted">Kelola pengajuan cuti dan pantau status persetujuannya</small>
                        </div>
                        <button type="button" class="btn btn-primary cursor-pointer" data-bs-toggle="modal" data-bs-target="#cutiModal">
                            <i class="bx bx-plus me-1"></i> Ajukan Cuti
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="cutiSkeleton" class="d-flex flex-column gap-2 mb-3">
                            <div class="skeuo-skeleton" style="height: 36px;"></div>
                            <div class="skeuo-skeleton" style="height: 44px;"></div>
                            <div class="skeuo-skeleton" style="height: 44px;"></div>
                        </div>

                        <div id="cutiTableWrap" class="d-none">
                            <!-- Desktop Table -->
                            <div class="table-responsive d-none d-md-block">
                                <table class="table table-hover align-middle mb-0 text-center">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal Pengajuan</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Kategori Cuti</th>
                                        <th>Alasan Cuti</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($cuti as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}</td>
                                            <td>
                                                @if ($item->kategori_cuti === 'acara_keluarga')
                                                    Acara Keluarga
                                                @elseif ($item->kategori_cuti === 'liburan')
                                                    Liburan
                                                @elseif ($item->kategori_cuti === 'hamil')
                                                    Hamil
                                                @else
                                                    {{ ucfirst(str_replace('_', ' ', $item->kategori_cuti)) }}
                                                @endif
                                            </td>
                                            <td>{{ $item->alasan }}</td>
                                            <td>
                                                @if ($item->status_cuti === 'Diterima')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @elseif ($item->status_cuti === 'Ditolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-5">
                                                <i class="bx bx-calendar-x fs-2 d-block mb-2 opacity-50"></i>
                                                Belum ada pengajuan cuti. Klik <strong>Ajukan Cuti</strong> untuk membuat pengajuan baru.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            </div>

                            <!-- Mobile Card List -->
                            <div class="d-md-none d-flex flex-column gap-3">
                                @forelse ($cuti as $item)
                                    <div class="p-3 rounded-3 border bg-white shadow-sm">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong class="text-dark">
                                                @if ($item->kategori_cuti === 'acara_keluarga') Acara Keluarga
                                                @elseif ($item->kategori_cuti === 'liburan') Liburan
                                                @elseif ($item->kategori_cuti === 'hamil') Hamil
                                                @else {{ ucfirst(str_replace('_', ' ', $item->kategori_cuti)) }}
                                                @endif
                                            </strong>
                                            @if ($item->status_cuti === 'Diterima')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($item->status_cuti === 'Ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </div>
                                        <div class="small text-muted mb-1">
                                            <i class="bx bx-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
                                            &ndash;
                                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="small text-dark">{{ $item->alasan }}</div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="bx bx-calendar-x fs-2 d-block mb-2 opacity-50"></i>
                                        Belum ada pengajuan cuti. Klik <strong>Ajukan Cuti</strong> untuk membuat pengajuan baru.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Ajukan Cuti -->
    <div class="modal fade" id="cutiModal" tabindex="-1" aria-labelledby="cutiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="cutiModalLabel">Ajukan Cuti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('cuti.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id_user" value="{{ Auth::id() }}">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="tanggal_cuti" class="form-label">Tanggal Mulai Cuti</label>
                                <input type="date" class="form-control" id="tanggal_cuti" name="tanggal_cuti" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai Cuti</label>
                                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Kategori Cuti</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="kategori_cuti" id="acara_keluarga" value="acara_keluarga" required>
                                    <label class="form-check-label" for="acara_keluarga">Acara Keluarga</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="kategori_cuti" id="liburan" value="liburan" required>
                                    <label class="form-check-label" for="liburan">Liburan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="kategori_cuti" id="hamil" value="hamil" required>
                                    <label class="form-check-label" for="hamil">Hamil</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="alasan" class="form-label">Alasan Cuti</label>
                            <textarea class="form-control" id="alasan" name="alasan" rows="3" placeholder="Tuliskan alasan pengajuan cuti..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary cursor-pointer">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.getElementById('cutiSkeleton')?.classList.add('d-none');
                document.getElementById('cutiTableWrap')?.classList.remove('d-none');
            }, 160);
        });
    </script>
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ $errors->first() }}',
            });
        </script>
    @endif
@endsection
