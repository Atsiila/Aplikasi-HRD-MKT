@extends('layouts.admin.template')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Monitoring /</span> Log Aktivitas &amp; Perubahan</h4>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">Riwayat Aktivitas Pengguna</h5>
                    <small class="text-muted">Mencatat perubahan profil, registrasi wajah, absensi, dan aktivitas lainnya.</small>
                </div>
                <form action="{{ route('activity-logs.index') }}" method="GET" class="d-flex gap-2">
                    <select name="action" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Aktivitas --</option>
                        @foreach ($actions as $act)
                            <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>
                                {{ strtoupper(str_replace('_', ' ', $act)) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>Detail Perubahan</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') }}
                                </td>
                                <td class="fw-semibold">{{ $log->user?->nama_pegawai ?? 'System' }}</td>
                                <td>
                                    <span class="badge bg-label-primary">
                                        {{ strtoupper(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </td>
                                <td>{{ $log->description }}</td>
                                <td>
                                    @if (is_array($log->changes) && count($log->changes) > 0)
                                        <ul class="list-unstyled mb-0 small">
                                            @foreach ($log->changes as $field => $diff)
                                                <li>
                                                    <strong>{{ $field }}:</strong>
                                                    <span class="text-muted">{{ $diff['old'] ?? '-' }}</span>
                                                    &rarr;
                                                    <span class="text-success fw-semibold">{{ $diff['new'] ?? '-' }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada log aktivitas tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="card-footer">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
