@extends('layouts.guest')

@section('content')
<div class="auth-wrap">
    <div class="auth-hero">
        <div class="brand">
            <div class="brand-mark"><i class="bi bi-heart-pulse-fill"></i></div>
            <div>
                <h1>SI-POS</h1>
                <p>Sistem Informasi Posyandu</p>
            </div>
        </div>

        <div class="hero-main">
            <h2>Pendataan Posyandu yang rapi, cepat, dan mudah.</h2>
            <p>Kelola data anak/balita, ibu hamil, dan lansia dalam satu sistem terpadu. Catat pemeriksaan, pantau imunisasi, dan buat laporan dengan lebih efisien.</p>
            <div class="hero-points">
                <div class="hero-point"><i class="bi bi-check-circle-fill"></i><span>Biodata pasien tersimpan terstruktur dan mudah dicari.</span></div>
                <div class="hero-point"><i class="bi bi-check-circle-fill"></i><span>Riwayat pemeriksaan tersimpan per tanggal tanpa menimpa data lama.</span></div>
                <div class="hero-point"><i class="bi bi-check-circle-fill"></i><span>Laporan kegiatan dapat diekspor dan dicetak.</span></div>
            </div>
        </div>

        <div class="hero-foot">
            &copy; {{ date('Y') }} SI-POS &middot; Posyandu Flamboyan, Kampung Bambu Pemali, Merauke
        </div>
    </div>

    <div class="auth-form-side">
        <div class="auth-card">
            <div class="badge-top"><i class="bi bi-shield-lock-fill"></i> Akses Petugas</div>
            <h3>Masuk ke akun Anda</h3>
            <p class="sub">Gunakan email dan password yang terdaftar untuk mengelola data Posyandu.</p>

            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger" style="border-radius:12px; font-size:14px;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@posyandu.id" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-icon">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember" style="font-size:13px; color:#5f6f7f;">Ingat saya</label>
                    </div>
                </div>
                <button type="submit" class="btn-brand">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <div class="mt-4 p-3" style="background:#f8faf8; border:1px solid #e6efe8; border-radius:12px; font-size:12px; color:#5f6f7f;">
                <div class="fw-bold text-dark mb-1"><i class="bi bi-info-circle me-1 text-success"></i>Akun demo</div>
                <div>Admin: <code>admin@posyandu.id</code> / <code>password</code></div>
                <div>Kader: <code>kader@posyandu.id</code> / <code>password</code></div>
            </div>
        </div>
    </div>
</div>
@endsection

