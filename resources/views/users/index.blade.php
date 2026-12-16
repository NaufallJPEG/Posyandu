@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun admin, kader, dan petugas kesehatan')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Manajemen Pengguna</h2>
        <p class="subtitle">Atur akun dan hak akses pengguna sistem.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-plus text-success me-2"></i>Tambah Pengguna</div>
            <div class="card-body">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="mb-3"><label class="form-label">Nama *</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
                    <div class="mb-3"><label class="form-label">Peran *</label>
                        <select name="role" class="form-select" required>
                            <option value="kader">Kader Posyandu</option>
                            <option value="petugas">Petugas Kesehatan</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">No. Telepon</label><input type="text" name="phone" class="form-control"></div>
                    <button class="btn btn-brand w-100">Simpan Pengguna</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-people text-success me-2"></i>Daftar Pengguna</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Telepon</th><th></th></tr></thead>
                        <tbody>
                            @foreach($users as $u)
                            <tr>
                                <td class="fw-semibold">{{ $u->name }} @if($u->id===auth()->id()) <span class="badge text-bg-light border">Anda</span>@endif</td>
                                <td style="font-size:13px;color:#6c7a89;">{{ $u->email }}</td>
                                <td><span class="badge" style="background:#E8F5E9;color:#198754;">{{ $u->roleLabel() }}</span></td>
                                <td style="font-size:13px;">{{ $u->phone ?: '-' }}</td>
                                <td class="text-end" style="white-space:nowrap;">
                                    <button class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}"><i class="bi bi-pencil"></i></button>
                                    @if($u->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" id="del-user-{{ $u->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('del-user-{{ $u->id }}','pengguna {{ addslashes($u->name) }}')"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            <div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="border-radius:16px;">
                                        <div class="modal-header"><h5 class="modal-title fw-bold">Edit Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <form action="{{ route('users.update', $u) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ $u->name }}" required></div>
                                                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $u->email }}" required></div>
                                                <div class="mb-3"><label class="form-label">Password Baru (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control" minlength="6"></div>
                                                <div class="mb-3"><label class="form-label">Peran</label>
                                                    <select name="role" class="form-select" required>
                                                        <option value="kader" {{ $u->role=='kader'?'selected':'' }}>Kader Posyandu</option>
                                                        <option value="petugas" {{ $u->role=='petugas'?'selected':'' }}>Petugas Kesehatan</option>
                                                        <option value="admin" {{ $u->role=='admin'?'selected':'' }}>Admin</option>
                                                    </select>
                                                </div>
                                                <div class="mb-0"><label class="form-label">No. Telepon</label><input type="text" name="phone" class="form-control" value="{{ $u->phone }}"></div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                                <button class="btn btn-brand">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @if($users->hasPages())<div class="card-footer bg-white">{{ $users->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
