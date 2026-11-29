@extends('layouts.user.template')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0 fw-bold text-dark">Riwayat Penggajian</h5>
                            <small class="text-muted">Daftar gaji, bonus, dan potongan yang tercatat untuk pegawai</small>
                        </div>
                        <span class="u-pill-well">
                            <i class="bx bx-wallet text-primary me-1"></i> Total Data: {{ $penggajian->count() }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div id="penggajianSkeleton" class="d-flex flex-column gap-2 mb-3">
                            <div class="skeuo-skeleton" style="height: 36px;"></div>
                            <div class="skeuo-skeleton" style="height: 44px;"></div>
                            <div class="skeuo-skeleton" style="height: 44px;"></div>
                        </div>

                        <div id="penggajianTableWrap" class="d-none">
                            <!-- Desktop Table -->
                            <div class="table-responsive d-none d-md-block">
                                <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pegawai</th>
                                        <th>Tanggal</th>
                                        <th>Gaji Pokok</th>
                                        <th>Bonus</th>
                                        <th>Potongan</th>
                                        <th>Total Diterima</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($penggajian as $data)
                                        @php
                                            $jumlah = (int) ($data->jumlah_gaji ?? 0);
                                            $bonus = (int) ($data->bonus ?? 0);
                                            $potongan = (int) ($data->potongan ?? 0);
                                            $total = $jumlah + $bonus - $potongan;
                                            $tglText = $data->tanggal_gaji ? \Carbon\Carbon::parse($data->tanggal_gaji)->translatedFormat('d F Y') : '-';
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-semibold">{{ $data->pegawai->nama_pegawai ?? '-' }}</td>
                                            <td>{{ $tglText }}</td>
                                            <td>Rp {{ number_format($jumlah, 0, ',', '.') }}</td>
                                            <td class="text-success">
                                                {{ $bonus > 0 ? '+Rp ' . number_format($bonus, 0, ',', '.') : 'Rp 0' }}
                                            </td>
                                            <td class="text-danger">
                                                {{ $potongan > 0 ? '-Rp ' . number_format($potongan, 0, ',', '.') : 'Rp 0' }}
                                            </td>
                                            <td class="fw-bold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-outline-secondary cursor-pointer"
                                                    onclick="openSlipModal(@js($data->pegawai->nama_pegawai ?? '-'), @js($tglText), {{ $jumlah }}, {{ $bonus }}, {{ $potongan }}, {{ $total }})">
                                                    <i class="bx bx-receipt me-1"></i> Detail
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-5">
                                                <i class="bx bx-wallet fs-2 d-block mb-2 opacity-50"></i>
                                                Belum ada data penggajian yang tercatat.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            </div>

                            <!-- Mobile Card List -->
                            <div class="d-md-none d-flex flex-column gap-3">
                                @forelse ($penggajian as $data)
                                    @php
                                        $jumlah = (int) ($data->jumlah_gaji ?? 0);
                                        $bonus = (int) ($data->bonus ?? 0);
                                        $potongan = (int) ($data->potongan ?? 0);
                                        $total = $jumlah + $bonus - $potongan;
                                        $tglText = $data->tanggal_gaji ? \Carbon\Carbon::parse($data->tanggal_gaji)->translatedFormat('d F Y') : '-';
                                    @endphp
                                    <div class="p-3 rounded-3 border bg-white shadow-sm">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <div class="fw-bold text-dark">{{ $data->pegawai->nama_pegawai ?? '-' }}</div>
                                                <small class="text-muted">{{ $tglText }}</small>
                                            </div>
                                            <span class="fw-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between small text-muted mb-2">
                                            <span>Pokok: Rp {{ number_format($jumlah, 0, ',', '.') }}</span>
                                            <span class="text-danger">{{ $potongan > 0 ? '-Rp ' . number_format($potongan, 0, ',', '.') : 'Potongan: Rp 0' }}</span>
                                        </div>
                                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 cursor-pointer"
                                            onclick="openSlipModal(@js($data->pegawai->nama_pegawai ?? '-'), @js($tglText), {{ $jumlah }}, {{ $bonus }}, {{ $potongan }}, {{ $total }})">
                                            <i class="bx bx-receipt me-1"></i> Lihat Detail Slip
                                        </button>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="bx bx-wallet fs-2 d-block mb-2 opacity-50"></i>
                                        Belum ada data penggajian yang tercatat.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Slip Gaji -->
    <div class="modal fade" id="slipGajiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Slip Gaji</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 rounded-3 border bg-light d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Nama Pegawai</span>
                            <strong id="slipNama" class="text-dark">-</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Tanggal Gaji</span>
                            <strong id="slipTanggal" class="text-dark">-</strong>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Gaji Pokok</span>
                            <span id="slipPokok" class="fw-semibold text-dark">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Bonus</span>
                            <span id="slipBonus" class="fw-semibold text-success">+Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Potongan</span>
                            <span id="slipPotongan" class="fw-semibold text-danger">-Rp 0</span>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Total Diterima</span>
                            <h5 id="slipTotal" class="mb-0 fw-bold text-primary">Rp 0</h5>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function formatRp(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function openSlipModal(nama, tanggal, pokok, bonus, potongan, total) {
            document.getElementById('slipNama').textContent = nama;
            document.getElementById('slipTanggal').textContent = tanggal;
            document.getElementById('slipPokok').textContent = formatRp(pokok);
            document.getElementById('slipBonus').textContent = (bonus > 0 ? '+' : '') + formatRp(bonus);
            document.getElementById('slipPotongan').textContent = (potongan > 0 ? '-' : '') + formatRp(potongan);
            document.getElementById('slipTotal').textContent = formatRp(total);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('slipGajiModal')).show();
        }

        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.getElementById('penggajianSkeleton')?.classList.add('d-none');
                document.getElementById('penggajianTableWrap')?.classList.remove('d-none');
            }, 160);
        });
    </script>
@endsection
