@extends('layouts.admin.template')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Cuti /</span> Lihat Cuti</h4>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Pegawai Sedang Cuti Hari Ini</h5>
            <span class="badge bg-label-primary">{{ $cutiHariIni->count() }} pegawai</span>
        </div>
        <div class="card-body">
            @if ($cutiHariIni->isEmpty())
                <div class="alert alert-warning" role="alert">
                    Tidak ada pegawai yang sedang cuti hari ini.
                </div>
            @else
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered table-hover text-center">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pegawai</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Kategori Cuti</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cutiHariIni as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($data->pegawai)->nama_pegawai }}</td>
                                    <td>{{ \Carbon\Carbon::parse($data->tanggal_mulai)->translatedFormat('d F Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($data->tanggal_selesai)->translatedFormat('d F Y') }}</td>
                                    <td>{{ str_replace('_', ' ', $data->kategori_cuti) }}</td>
                                    <td>
                                        @if ($data->status_cuti === 'Diterima')
                                            <span class="badge bg-label-info">Diterima</span>
                                        @else
                                            <span class="badge bg-label-secondary">Menunggu</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
