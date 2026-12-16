@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan data dan aktivitas Posyandu')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Selamat datang, {{ auth()->user()->name }} 👋</h2>
        <p class="subtitle">Berikut ringkasan kegiatan Posyandu hari ini, {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}.</p>
    </div>
    <div class="no-print">
        <a href="{{ route('patients.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Tambah Pasien</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-emoji-smile-fill"></i></div>
            <div>
                <div class="stat-label">Anak / Balita</div>
                <div class="stat-value">{{ $totalAnak }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-person-hearts"></i></div>
            <div>
                <div class="stat-label">Ibu Hamil</div>
                <div class="stat-value">{{ $totalIbuHamil }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-person-walking"></i></div>
            <div>
                <div class="stat-label">Lansia</div>
                <div class="stat-value">{{ $totalLansia }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-clipboard2-pulse-fill"></i></div>
            <div>
                <div class="stat-label">Kunjungan Bulan Ini</div>
                <div class="stat-value">{{ $kunjunganBulanIni }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-fill text-success me-2"></i>Grafik Kunjungan Pemeriksaan (6 Bulan Terakhir)</span>
            </div>
            <div class="card-body">
                <canvas id="visitChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart-fill text-success me-2"></i>Komposisi Pasien</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="max-width:280px; width:100%;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event-fill text-success me-2"></i>Jadwal Posyandu Terdekat</span>
                <a href="{{ route('schedules.index') }}" class="btn btn-sm btn-soft">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($jadwalTerdekat as $jadwal)
                    <div class="d-flex gap-3 p-3 border-bottom">
                        <div class="text-center" style="width:52px; flex-shrink:0;">
                            <div style="background:#E8F5E9; border-radius:12px; padding:8px 4px;">
                                <div style="font-size:11px; color:#198754; font-weight:700; text-transform:uppercase;">{{ $jadwal->date->translatedFormat('M') }}</div>
                                <div style="font-size:20px; font-weight:800; color:#146c43; line-height:1.1;">{{ $jadwal->date->format('d') }}</div>
                            </div>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size:14px;">{{ $jadwal->title }}</div>
                            <div style="font-size:12px; color:#6c7a89;">
                                <i class="bi bi-clock me-1"></i>{{ $jadwal->time ? \Carbon\Carbon::parse($jadwal->time)->format('H:i') : '-' }} WIT
                                @if($jadwal->location) &middot; <i class="bi bi-geo-alt me-1"></i>{{ $jadwal->location }} @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <div>Belum ada jadwal terdekat.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity text-success me-2"></i>Aktivitas Terbaru</span>
                <span class="badge" style="background:#E8F5E9; color:#198754;">{{ $totalImunisasi }} imunisasi tercatat</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th></tr></thead>
                        <tbody>
                        @forelse($aktivitasTerbaru as $log)
                            <tr>
                                <td style="white-space:nowrap; font-size:13px; color:#6c7a89;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                <td style="font-size:13px;">{{ $log->user->name ?? 'Sistem' }}</td>
                                <td style="font-size:13px;">
                                    <span class="badge rounded-pill text-bg-light border me-1">{{ $log->action }}</span>
                                    {{ $log->description ?? ($log->entity_type . ' #' . $log->entity_id) }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada aktivitas.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const visitCtx = document.getElementById('visitChart');
    new Chart(visitCtx, {
        type: 'bar',
        data: {
            labels: @json($visitChart['labels']),
            datasets: [
                { label: 'Anak/Balita', data: @json($visitChart['anak']), backgroundColor: '#198754', borderRadius: 6 },
                { label: 'Ibu Hamil', data: @json($visitChart['ibu']), backgroundColor: '#e83e8c', borderRadius: 6 },
                { label: 'Lansia', data: @json($visitChart['lansia']), backgroundColor: '#fd7e14', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    const catCtx = document.getElementById('categoryChart');
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: @json($categoryChart['labels']),
            datasets: [{
                data: @json($categoryChart['data']),
                backgroundColor: ['#198754', '#e83e8c', '#fd7e14'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            cutout: '68%',
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
