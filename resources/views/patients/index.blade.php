@extends('layouts.app')
@section('title', 'Data Pasien')
@section('page_title', 'Data Pasien')
@section('page_subtitle', 'Kelola biodata pasien Posyandu')

@section('content')
@php
    $catLabel = match($category ?? '') {
        'anak' => 'Anak/Balita',
        'ibu_hamil' => 'Ibu Hamil',
        'lansia' => 'Lansia',
        default => 'Semua Pasien'
    };
@endphp
<div class="page-header">
    <div>
        <h2 class="title">Data {{ $catLabel }}</h2>
        <p class="subtitle">Cari, lihat, tambah, dan perbarui biodata pasien.</p>
    </div>
    <div class="no-print">
        @if(auth()->user()->canManage())
        <a href="{{ route('patients.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Tambah Pasien</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('patients.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label mb-1">Cari pasien</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Nama, NIK, atau alamat...">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label mb-1">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    <option value="anak" {{ $category=='anak'?'selected':'' }}>Anak/Balita</option>
                    <option value="ibu_hamil" {{ $category=='ibu_hamil'?'selected':'' }}>Ibu Hamil</option>
                    <option value="lansia" {{ $category=='lansia'?'selected':'' }}>Lansia</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-brand w-100" type="submit">Filter</button>
                <a href="{{ route('patients.index') }}" class="btn btn-light border w-100">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Pasien</th>
                        <th>NIK</th>
                        <th>Kategori</th>
                        <th>Umur</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th class="text-end" style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($p->photo)
                                    <img src="{{ asset('storage/'.$p->photo) }}" alt="" style="width:40px;height:40px;border-radius:12px;object-fit:cover;">
                                @else
                                    <div style="width:40px;height:40px;border-radius:12px;background:#E8F5E9;color:#198754;display:grid;place-items:center;font-weight:800;">
                                        {{ strtoupper(mb_substr($p->name,0,1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold" style="font-size:14px;">{{ $p->name }}</div>
                                    <div style="font-size:12px;color:#6c7a89;">{{ $p->genderLabel() }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px; color:#5f6f7f;">{{ $p->nik }}</td>
                        <td>
                            @php $badge = match($p->category){'anak'=>'badge-anak','ibu_hamil'=>'badge-ibu','lansia'=>'badge-lansia',default=>'bg-secondary'}; @endphp
                            <span class="badge-cat {{ $badge }}">{{ $p->categoryLabel() }}</span>
                        </td>
                        <td style="font-size:13px;">{{ $p->age_label }}</td>
                        <td style="font-size:13px; color:#5f6f7f;">{{ \Illuminate\Support\Str::limit($p->address, 35) ?: '-' }}</td>
                        <td style="font-size:13px; color:#5f6f7f;">{{ $p->phone ?: '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('patients.show', $p) }}" class="btn btn-sm btn-light border" title="Detail"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->canManage())
                            <a href="{{ route('patients.edit', $p) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('patients.destroy', $p) }}" method="POST" class="d-inline" id="del-patient-{{ $p->id }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-light border text-danger" title="Hapus" onclick="confirmDelete('del-patient-{{ $p->id }}','pasien {{ addslashes($p->name) }}')"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <div class="fw-semibold">Belum ada data pasien.</div>
                                <div style="font-size:13px;">Tambahkan pasien baru untuk mulai mencatat data Posyandu.</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($patients->hasPages())
    <div class="card-footer bg-white" style="border-radius:0 0 18px 18px;">
        {{ $patients->links() }}
    </div>
    @endif
</div>
@endsection
