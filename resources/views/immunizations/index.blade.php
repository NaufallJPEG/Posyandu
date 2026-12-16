@extends('layouts.app')
@section('title', 'Data Imunisasi')
@section('page_title', 'Data Imunisasi')
@section('page_subtitle', 'Pantau pemberian imunisasi dan jadwal berikutnya')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Data Imunisasi</h2>
        <p class="subtitle">Rekap pemberian vaksin per pasien. Pencatatan imunisasi baru dilakukan dari halaman detail pasien.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    @forelse($summary as $s)
    <div class="col-6 col-md-4 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-shield-check"></i></div>
            <div>
                <div class="stat-label">{{ $s->vaccine_name }}</div>
                <div class="stat-value" style="font-size:22px;">{{ $s->diberikan }} <span style="font-size:12px;color:#6c7a89;font-weight:600;">/ {{ $s->total }} dosis</span></div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="alert alert-light border">Belum ada ringkasan imunisasi.</div></div>
    @endforelse
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label mb-1">Cari (nama pasien / vaksin)</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari...">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="diberikan" {{ $status=='diberikan'?'selected':'' }}>Diberikan</option>
                    <option value="terjadwal" {{ $status=='terjadwal'?'selected':'' }}>Terjadwal</option>
                    <option value="tertunda" {{ $status=='tertunda'?'selected':'' }}>Tertunda</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-brand w-100">Filter</button>
                <a href="{{ route('immunizations.index') }}" class="btn btn-light border w-100">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Tanggal</th><th>Pasien</th><th>Vaksin</th><th>Dosis</th><th>Status</th><th>Jadwal Berikutnya</th><th>Petugas</th></tr></thead>
                <tbody>
                    @forelse($immunizations as $im)
                    <tr>
                        <td style="white-space:nowrap;">{{ $im->administration_date->format('d/m/Y') }}</td>
                        <td>
                            @if($im->patient)
                                <a href="{{ route('patients.show', $im->patient) }}" class="fw-semibold text-decoration-none" style="color:#146c43;">{{ $im->patient->name }}</a>
                                <div style="font-size:12px;color:#6c7a89;">{{ $im->patient->categoryLabel() }}</div>
                            @else - @endif
                        </td>
                        <td>{{ $im->vaccine_name }}</td>
                        <td>Ke-{{ $im->dose_number }}</td>
                        <td>@php $sc = match($im->status){'diberikan'=>'success','terjadwal'=>'primary','tertunda'=>'warning',default=>'secondary'}; @endphp
                            <span class="badge text-bg-{{ $sc }}">{{ $im->statusLabel() }}</span></td>
                        <td>{{ $im->next_schedule_date?->format('d/m/Y') ?? '-' }}</td>
                        <td style="font-size:13px;color:#6c7a89;">{{ $im->officer->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-shield-plus"></i><div>Belum ada data imunisasi.</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($immunizations->hasPages())<div class="card-footer bg-white">{{ $immunizations->links() }}</div>@endif
</div>
@endsection
