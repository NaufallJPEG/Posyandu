@extends('layouts.app')
@section('title', $patient->exists ? 'Edit Pasien' : 'Tambah Pasien')
@section('page_title', $patient->exists ? 'Edit Pasien' : 'Tambah Pasien')
@section('page_subtitle', $patient->exists ? 'Perbarui biodata pasien' : 'Tambahkan biodata pasien baru')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">{{ $patient->exists ? 'Edit Biodata Pasien' : 'Tambah Pasien Baru' }}</h2>
        <p class="subtitle">Lengkapi data pasien dengan benar. NIK digunakan untuk mencegah duplikasi data.</p>
    </div>
    <a href="{{ route('patients.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($patient->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">NIK <span class="text-danger">*</span></label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik', $patient->nik) }}" placeholder="16 digit NIK" maxlength="16" required>
                    <div class="form-text">Wajib 16 digit, harus unik.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $patient->name) }}" placeholder="Nama lengkap pasien" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="gender" class="form-select" required>
                        <option value="">Pilih...</option>
                        <option value="L" {{ old('gender', $patient->gender)=='L'?'selected':'' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $patient->gender)=='P'?'selected':'' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', optional($patient->birth_date)->format('Y-m-d')) }}" required>
                    <div class="form-text">Umur akan dihitung otomatis.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Pasien <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="">Pilih...</option>
                        <option value="anak" {{ old('category', $patient->category)=='anak'?'selected':'' }}>Anak/Balita</option>
                        <option value="ibu_hamil" {{ old('category', $patient->category)=='ibu_hamil'?'selected':'' }}>Ibu Hamil</option>
                        <option value="lansia" {{ old('category', $patient->category)=='lansia'?'selected':'' }}>Lansia</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}" placeholder="Contoh: 0812xxxxxxx">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <div class="form-text">JPG/PNG, maks. 2MB. Opsional.</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap">{{ old('address', $patient->address) }}</textarea>
                </div>
            </div>

            @if($patient->photo)
                <div class="mt-3">
                    <div class="form-label">Foto saat ini</div>
                    <img src="{{ asset('storage/'.$patient->photo) }}" alt="Foto" style="width:90px;height:90px;object-fit:cover;border-radius:14px;border:1px solid #e5e9ee;">
                </div>
            @endif

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-brand"><i class="bi bi-save me-1"></i> {{ $patient->exists ? 'Simpan Perubahan' : 'Simpan Pasien' }}</button>
                <a href="{{ $patient->exists ? route('patients.show', $patient) : route('patients.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
