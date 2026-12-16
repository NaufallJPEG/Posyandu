@extends('layouts.app')
@section('title', 'Jadwal Posyandu')
@section('page_title', 'Jadwal Posyandu')
@section('page_subtitle', 'Kelola jadwal kegiatan Posyandu')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Jadwal Kegiatan</h2>
        <p class="subtitle">Atur jadwal penimbangan, imunisasi, dan kegiatan Posyandu lainnya.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle text-success me-2"></i>Tambah Jadwal</div>
            <div class="card-body">
                @if(auth()->user()->canManage())
                <form action="{{ route('schedules.store') }}" method="POST">
                    @csrf
                    <div class="mb-3"><label class="form-label">Nama Kegiatan *</label><input type="text" name="title" class="form-control" required placeholder="Contoh: Penimbangan Balita"></div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label">Tanggal *</label><input type="date" name="date" class="form-control" required></div>
                        <div class="col-6"><label class="form-label">Waktu</label><input type="time" name="time" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Lokasi</label><input type="text" name="location" class="form-control" placeholder="Contoh: Balai Kampung Bambu Pemali"></div>
                    <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="description" class="form-control" rows="3" placeholder="Keterangan tambahan"></textarea></div>
                    <button class="btn btn-brand w-100">Simpan Jadwal</button>
                </form>
                @else
                    <p class="text-muted mb-0">Hanya admin/kader yang dapat menambah jadwal.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-calendar-event text-success me-2"></i>Daftar Jadwal</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Tanggal</th><th>Kegiatan</th><th>Waktu</th><th>Lokasi</th><th></th></tr></thead>
                        <tbody>
                            @forelse($schedules as $s)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <div class="fw-semibold">{{ $s->date->format('d/m/Y') }}</div>
                                    <div style="font-size:12px;color:#6c7a89;">{{ $s->date->translatedFormat('l') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $s->title }}</div>
                                    @if($s->description)<div style="font-size:12px;color:#6c7a89;">{{ \Illuminate\Support\Str::limit($s->description, 50) }}</div>@endif
                                </td>
                                <td>{{ $s->time ? \Carbon\Carbon::parse($s->time)->format('H:i') : '-' }}</td>
                                <td>{{ $s->location ?: '-' }}</td>
                                <td class="text-end" style="white-space:nowrap;">
                                    @if(auth()->user()->canManage())
                                    <button class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#editSchedule{{ $s->id }}"><i class="bi bi-pencil"></i></button>
                                    <form action="{{ route('schedules.destroy', $s) }}" method="POST" class="d-inline" id="del-sch-{{ $s->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('del-sch-{{ $s->id }}','jadwal {{ addslashes($s->title) }}')"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>

                            {{-- Modal Edit --}}
                            <div class="modal fade" id="editSchedule{{ $s->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="border-radius:16px;">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Jadwal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('schedules.update', $s) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3"><label class="form-label">Nama Kegiatan</label><input type="text" name="title" class="form-control" value="{{ $s->title }}" required></div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ $s->date->format('Y-m-d') }}" required></div>
                                                    <div class="col-6"><label class="form-label">Waktu</label><input type="time" name="time" class="form-control" value="{{ $s->time ? \Carbon\Carbon::parse($s->time)->format('H:i') : '' }}"></div>
                                                </div>
                                                <div class="mb-3"><label class="form-label">Lokasi</label><input type="text" name="location" class="form-control" value="{{ $s->location }}"></div>
                                                <div class="mb-0"><label class="form-label">Keterangan</label><textarea name="description" class="form-control" rows="3">{{ $s->description }}</textarea></div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                                <button class="btn btn-brand">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="5"><div class="empty-state"><i class="bi bi-calendar-x"></i><div>Belum ada jadwal.</div></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($schedules->hasPages())<div class="card-footer bg-white">{{ $schedules->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
