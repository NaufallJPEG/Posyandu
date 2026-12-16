@extends('layouts.app')
@section('title', 'Riwayat Pemeriksaan')
@section('page_title', 'Riwayat Pemeriksaan')
@section('page_subtitle', 'Daftar pemeriksaan terbaru dari semua kategori pasien')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Riwayat Pemeriksaan</h2>
        <p class="subtitle">Rekap pemeriksaan terbaru. Pencatatan pemeriksaan baru dilakukan dari halaman detail pasien.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-emoji-smile-fill text-success me-2"></i>Pemeriksaan Anak/Balita (Terbaru)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Tanggal</th><th>Pasien</th><th>TB (cm)</th><th>BB (kg)</th><th>Lingkar Kepala</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse($child as $r)
                    <tr>
                        <td>{{ $r->examination_date->format('d/m/Y') }}</td>
                        <td>@if($r->patient)<a href="{{ route('patients.show',$r->patient) }}" class="fw-semibold text-decoration-none" style="color:#146c43;">{{ $r->patient->name }}</a>@else - @endif</td>
                        <td>{{ $r->height ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->head_circumference ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->notes,40) ?: '-' }}</td>
                    </tr>
                    @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-person-hearts text-danger me-2"></i>Pemeriksaan Ibu Hamil (Terbaru)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Tanggal</th><th>Pasien</th><th>UK (mg)</th><th>BB</th><th>Tekanan Darah</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse($pregnancy as $r)
                    <tr>
                        <td>{{ $r->examination_date->format('d/m/Y') }}</td>
                        <td>@if($r->patient)<a href="{{ route('patients.show',$r->patient) }}" class="fw-semibold text-decoration-none" style="color:#146c43;">{{ $r->patient->name }}</a>@else - @endif</td>
                        <td>{{ $r->gestational_age ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->blood_pressure ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->notes,40) ?: '-' }}</td>
                    </tr>
                    @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-person-walking text-warning me-2"></i>Pemeriksaan Lansia (Terbaru)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Tanggal</th><th>Pasien</th><th>TB</th><th>BB</th><th>Tekanan Darah</th><th>Keluhan</th></tr></thead>
                <tbody>
                    @forelse($elderly as $r)
                    <tr>
                        <td>{{ $r->examination_date->format('d/m/Y') }}</td>
                        <td>@if($r->patient)<a href="{{ route('patients.show',$r->patient) }}" class="fw-semibold text-decoration-none" style="color:#146c43;">{{ $r->patient->name }}</a>@else - @endif</td>
                        <td>{{ $r->height ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->blood_pressure ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->complaints,40) ?: '-' }}</td>
                    </tr>
                    @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
