@extends('layouts.app')
@section('title', 'Riwayat Penyakit')
@section('page_title', 'Riwayat Penyakit')
@section('page_subtitle', 'Catatan penyakit dan alergi pasien')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Riwayat Penyakit & Alergi</h2>
        <p class="subtitle">Riwayat kondisi kesehatan pasien. Pencatatan baru dilakukan dari halaman detail pasien.</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-9">
                <label class="form-label mb-1">Cari (nama pasien / penyakit / alergi)</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari...">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-brand w-100">Cari</button>
                <a href="{{ route('medical-histories.index') }}" class="btn btn-light border w-100">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Tanggal</th><th>Pasien</th><th>Penyakit/Kondisi</th><th>Alergi</th><th>Catatan</th><th>Petugas</th></tr></thead>
                <tbody>
                    @forelse($histories as $h)
                    <tr>
                        <td style="white-space:nowrap;">{{ $h->recorded_date->format('d/m/Y') }}</td>
                        <td>
                            @if($h->patient)
                                <a href="{{ route('patients.show', $h->patient) }}" class="fw-semibold text-decoration-none" style="color:#146c43;">{{ $h->patient->name }}</a>
                            @else - @endif
                        </td>
                        <td>{{ $h->disease_name }}</td>
                        <td>{{ $h->allergy ?: '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($h->notes, 40) ?: '-' }}</td>
                        <td style="font-size:13px;color:#6c7a89;">{{ $h->recorder->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6"><div class="empty-state"><i class="bi bi-journal-medical"></i><div>Belum ada riwayat penyakit.</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($histories->hasPages())<div class="card-footer bg-white">{{ $histories->links() }}</div>@endif
</div>
@endsection
