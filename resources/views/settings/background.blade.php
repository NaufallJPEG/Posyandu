@extends('layouts.app')
@section('title', 'Pengaturan Background')
@section('page_title', 'Pengaturan Background')
@section('page_subtitle', 'Ubah tampilan latar website SI-POS')

@section('content')
<div class="page-header">
    <div>
        <h2 class="title">Pengaturan Background Website</h2>
        <p class="subtitle">Unggah gambar latar, atur posisi, ukuran, dan transparansi overlay. Pengaturan ini terpisah dari foto pasien.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-image text-success me-2"></i>Konfigurasi Background</div>
            <div class="card-body">
                <form action="{{ route('settings.background.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Unggah Gambar Background</label>
                        <input type="file" name="background_image" class="form-control" accept="image/*">
                        <div class="form-text">Format JPG/PNG/WEBP, maks. 4MB. Kosongkan jika tidak ingin mengganti gambar.</div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Posisi</label>
                            <select name="background_position" class="form-select">
                                @foreach(['center'=>'Tengah','top'=>'Atas','bottom'=>'Bawah','left'=>'Kiri','right'=>'Kanan'] as $v=>$l)
                                    <option value="{{ $v }}" {{ $setting->background_position==$v?'selected':'' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ukuran</label>
                            <select name="background_size" class="form-select">
                                @foreach(['cover'=>'Cover (penuhi layar)','contain'=>'Contain (utuh)','auto'=>'Auto'] as $v=>$l)
                                    <option value="{{ $v }}" {{ $setting->background_size==$v?'selected':'' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Transparansi Overlay Putih: <span id="opVal">{{ $setting->overlay_opacity }}</span>%</label>
                        <input type="range" name="overlay_opacity" class="form-range" min="0" max="90" value="{{ $setting->overlay_opacity }}" oninput="document.getElementById('opVal').textContent=this.value">
                        <div class="form-text">Semakin tinggi, gambar background semakin terlihat (overlay putih semakin tipis).</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand"><i class="bi bi-save me-1"></i> Simpan Pengaturan</button>
                    </div>
                </form>
                <form action="{{ route('settings.background.reset') }}" method="POST" class="mt-3" onsubmit="return confirm('Kembalikan background ke pengaturan awal?')">
                    @csrf
                    <button class="btn btn-light border text-danger"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset ke Default</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-eye text-success me-2"></i>Pratinjau Saat Ini</div>
            <div class="card-body">
                <div style="border-radius:14px; overflow:hidden; border:1px solid #e5e9ee; height:320px; position:relative; background:#f5f6f8;">
                    @if($setting->background_image)
                        <div style="position:absolute;inset:0;background-image:url('{{ asset('storage/'.$setting->background_image) }}');background-position:{{ $setting->background_position }};background-size:{{ $setting->background_size }};background-repeat:no-repeat;"></div>
                        <div style="position:absolute;inset:0;background:rgba(245,246,248,{{ 1 - ($setting->overlay_opacity/100) }});"></div>
                    @else
                        <div style="position:absolute;inset:0;display:grid;place-items:center;color:#8a97a3;">
                            <div class="text-center"><i class="bi bi-image" style="font-size:42px;"></i><div class="mt-2">Belum ada background kustom.</div><div style="font-size:12px;">Tampilan menggunakan warna default.</div></div>
                        </div>
                    @endif
                    <div style="position:absolute;left:20px;bottom:20px;right:20px;">
                        <div style="background:#fff;border-radius:12px;padding:14px 16px;box-shadow:0 6px 20px rgba(0,0,0,.08);">
                            <div style="font-weight:800;font-size:14px;color:#1f2d3d;">Contoh Kartu Konten</div>
                            <div style="font-size:12px;color:#6c7a89;">Beginilah tampilan konten di atas background.</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <strong>Status:</strong>
                    @if($setting->background_image)
                        <span class="text-success">Background kustom aktif</span>
                    @else
                        Default (tanpa gambar)
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
