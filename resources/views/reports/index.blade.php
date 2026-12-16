@extends('layouts.app')
@section('title', 'Laporan')
@section('page_title', 'Laporan Posyandu')
@section('page_subtitle', 'Rekap data dan ekspor laporan kegiatan')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Laporan Kegiatan Posyandu</h2>
        <p class="subtitle">Periode: {{ $start->translatedFormat('F Y') }}. Pilih periode dan kategori untuk menampilkan laporan.</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="{{ route('reports.export', ['month' => $month, 'category' => $category]) }}" class="btn btn-light border"><i class="bi bi-file-earmark-spreadsheet me-1 text-success"></i> Ekspor Excel (CSV)</a>
        <a href="{{ route('reports.print', ['month' => $month, 'category' => $category]) }}" target="_blank" class="btn btn-brand"><i class="bi bi-printer me-1"></i> Cetak / PDF</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1">Bulan</label>
                <input type="month" name="month" class="form-control" value="{{ $month }}">
            </div>
            <div class="col-md-5">
                <label class="form-label mb-1">Kategori Laporan</label>
                <select name="category" class="form-select">
                    <option value="all" {{ $category=='all'?'selected':'' }}>Semua</option>
                    <option value="pasien" {{ $category=='pasien'?'selected':'' }}>Data Pasien</option>
                    <option value="anak" {{ $category=='anak'?'selected':'' }}>Pemeriksaan Anak/Balita</option>
                    <option value="ibu_hamil" {{ $category=='ibu_hamil'?'selected':'' }}>Pemeriksaan Ibu Hamil</option>
                    <option value="lansia" {{ $category=='lansia'?'selected':'' }}>Pemeriksaan Lansia</option>
                    <option value="imunisasi" {{ $category=='imunisasi'?'selected':'' }}>Imunisasi</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-brand w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div><div class="stat-label">Anak/Balita</div><div class="stat-value" style="font-size:24px;">{{ $summary['anak'] }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div><div class="stat-label">Ibu Hamil</div><div class="stat-value" style="font-size:24px;">{{ $summary['ibu_hamil'] }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div><div class="stat-label">Lansia</div><div class="stat-value" style="font-size:24px;">{{ $summary['lansia'] }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-3"><div class="stat-card"><div><div class="stat-label">Imunisasi (Periode)</div><div class="stat-value" style="font-size:24px;">{{ $summary['imunisasi'] }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-3"><div class="stat-card"><div><div class="stat-label">Pemeriksaan (Periode)</div><div class="stat-value" style="font-size:24px;">{{ $summary['pemeriksaan'] }}</div></div></div></div>
</div>

@if(in_array($category, ['all','anak']) && $data['child']->count())
<div class="card mb-4">
    <div class="card-header">Pemeriksaan Anak/Balita</div>
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Tanggal</th><th>Nama</th><th>TB</th><th>BB</th><th>LK</th><th>Catatan</th></tr></thead>
        <tbody>@foreach($data['child'] as $r)<tr><td>{{ $r->examination_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->height ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->head_circumference ?? '-' }}</td><td>{{ $r->notes ?? '-' }}</td></tr>@endforeach</tbody>
    </table></div></div>
</div>
@endif

@if(in_array($category, ['all','ibu_hamil']) && $data['pregnancy']->count())
<div class="card mb-4">
    <div class="card-header">Pemeriksaan Ibu Hamil</div>
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Tanggal</th><th>Nama</th><th>UK (mg)</th><th>BB</th><th>TD</th><th>Catatan</th></tr></thead>
        <tbody>@foreach($data['pregnancy'] as $r)<tr><td>{{ $r->examination_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->gestational_age ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->blood_pressure ?? '-' }}</td><td>{{ $r->notes ?? '-' }}</td></tr>@endforeach</tbody>
    </table></div></div>
</div>
@endif

@if(in_array($category, ['all','lansia']) && $data['elderly']->count())
<div class="card mb-4">
    <div class="card-header">Pemeriksaan Lansia</div>
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Tanggal</th><th>Nama</th><th>TB</th><th>BB</th><th>TD</th><th>Keluhan</th></tr></thead>
        <tbody>@foreach($data['elderly'] as $r)<tr><td>{{ $r->examination_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->height ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->blood_pressure ?? '-' }}</td><td>{{ $r->complaints ?? '-' }}</td></tr>@endforeach</tbody>
    </table></div></div>
</div>
@endif

@if(in_array($category, ['all','imunisasi']) && $data['immunizations']->count())
<div class="card mb-4">
    <div class="card-header">Data Imunisasi</div>
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Tanggal</th><th>Pasien</th><th>Vaksin</th><th>Dosis</th><th>Status</th><th>Petugas</th></tr></thead>
        <tbody>@foreach($data['immunizations'] as $r)<tr><td>{{ $r->administration_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->vaccine_name }}</td><td>Ke-{{ $r->dose_number }}</td><td>{{ $r->statusLabel() }}</td><td>{{ $r->officer->name ?? '-' }}</td></tr>@endforeach</tbody>
    </table></div></div>
</div>
@endif

@if(in_array($category, ['all','pasien']) && $data['patients']->count())
<div class="card mb-4">
    <div class="card-header">Data Pasien</div>
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>NIK</th><th>Nama</th><th>Kategori</th><th>JK</th><th>Tgl Lahir</th><th>Umur</th><th>Alamat</th></tr></thead>
        <tbody>@foreach($data['patients'] as $p)<tr><td>{{ $p->nik }}</td><td>{{ $p->name }}</td><td>{{ $p->categoryLabel() }}</td><td>{{ $p->gender }}</td><td>{{ $p->birth_date?->format('d/m/Y') }}</td><td>{{ $p->age }}</td><td>{{ $p->address }}</td></tr>@endforeach</tbody>
    </table></div></div>
</div>
@endif

@if($data['child']->isEmpty() && $data['pregnancy']->isEmpty() && $data['elderly']->isEmpty() && $data['immunizations']->isEmpty() && $data['patients']->isEmpty())
<div class="card"><div class="card-body"><div class="empty-state"><i class="bi bi-file-earmark-x"></i><div>Tidak ada data untuk filter yang dipilih.</div></div></div></div>
@endif
@endsection
