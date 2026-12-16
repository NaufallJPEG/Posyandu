<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan Posyandu - {{ $month }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; margin-bottom: 24px; border-bottom: 2px solid #198754; padding-bottom: 12px; }
        .header h1 { font-size: 20px; margin: 0; font-weight: bold; color: #146c43; }
        .header p { margin: 2px 0; color: #555; }
        table { font-size: 11px; }
        th { background: #f0f7f2 !important; }
        .section-title { font-size: 13px; font-weight: bold; margin: 18px 0 8px; color: #146c43; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
    </style>
</head>
<body class="p-4">
    <div class="no-print mb-3 d-flex gap-2">
        <button onclick="window.print()" class="btn btn-success btn-sm">Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="btn btn-light btn-sm border">Tutup</button>
    </div>

    <div class="header">
        <h1>LAPORAN KEGIATAN POSYANDU</h1>
        <p>SI-POS - Sistem Informasi Posyandu</p>
        <p>Posyandu Flamboyan &middot; Kampung Bambu Pemali, Merauke</p>
        <p><strong>Periode: {{ $start->translatedFormat('F Y') }}</strong></p>
    </div>

    @if(in_array($category, ['all','anak']) && $data['child']->count())
        <div class="section-title">A. Pemeriksaan Anak/Balita</div>
        <table class="table table-bordered table-sm">
            <thead><tr><th>No</th><th>Tanggal</th><th>Nama</th><th>NIK</th><th>TB (cm)</th><th>BB (kg)</th><th>LK (cm)</th><th>Catatan</th></tr></thead>
            <tbody>@foreach($data['child'] as $i => $r)<tr><td>{{ $i+1 }}</td><td>{{ $r->examination_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->patient->nik ?? '-' }}</td><td>{{ $r->height ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->head_circumference ?? '-' }}</td><td>{{ $r->notes ?? '-' }}</td></tr>@endforeach</tbody>
        </table>
    @endif

    @if(in_array($category, ['all','ibu_hamil']) && $data['pregnancy']->count())
        <div class="section-title">B. Pemeriksaan Ibu Hamil</div>
        <table class="table table-bordered table-sm">
            <thead><tr><th>No</th><th>Tanggal</th><th>Nama</th><th>UK (mg)</th><th>BB (kg)</th><th>TD</th><th>Catatan</th></tr></thead>
            <tbody>@foreach($data['pregnancy'] as $i => $r)<tr><td>{{ $i+1 }}</td><td>{{ $r->examination_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->gestational_age ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->blood_pressure ?? '-' }}</td><td>{{ $r->notes ?? '-' }}</td></tr>@endforeach</tbody>
        </table>
    @endif

    @if(in_array($category, ['all','lansia']) && $data['elderly']->count())
        <div class="section-title">C. Pemeriksaan Lansia</div>
        <table class="table table-bordered table-sm">
            <thead><tr><th>No</th><th>Tanggal</th><th>Nama</th><th>TB</th><th>BB</th><th>TD</th><th>Keluhan</th></tr></thead>
            <tbody>@foreach($data['elderly'] as $i => $r)<tr><td>{{ $i+1 }}</td><td>{{ $r->examination_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->height ?? '-' }}</td><td>{{ $r->weight ?? '-' }}</td><td>{{ $r->blood_pressure ?? '-' }}</td><td>{{ $r->complaints ?? '-' }}</td></tr>@endforeach</tbody>
        </table>
    @endif

    @if(in_array($category, ['all','imunisasi']) && $data['immunizations']->count())
        <div class="section-title">D. Data Imunisasi</div>
        <table class="table table-bordered table-sm">
            <thead><tr><th>No</th><th>Tanggal</th><th>Pasien</th><th>Vaksin</th><th>Dosis</th><th>Status</th><th>Petugas</th></tr></thead>
            <tbody>@foreach($data['immunizations'] as $i => $r)<tr><td>{{ $i+1 }}</td><td>{{ $r->administration_date->format('d/m/Y') }}</td><td>{{ $r->patient->name ?? '-' }}</td><td>{{ $r->vaccine_name }}</td><td>Ke-{{ $r->dose_number }}</td><td>{{ $r->statusLabel() }}</td><td>{{ $r->officer->name ?? '-' }}</td></tr>@endforeach</tbody>
        </table>
    @endif

    @if(in_array($category, ['all','pasien']) && $data['patients']->count())
        <div class="section-title">E. Data Pasien</div>
        <table class="table table-bordered table-sm">
            <thead><tr><th>No</th><th>NIK</th><th>Nama</th><th>Kategori</th><th>JK</th><th>Tgl Lahir</th><th>Umur</th><th>Alamat</th></tr></thead>
            <tbody>@foreach($data['patients'] as $i => $p)<tr><td>{{ $i+1 }}</td><td>{{ $p->nik }}</td><td>{{ $p->name }}</td><td>{{ $p->categoryLabel() }}</td><td>{{ $p->gender }}</td><td>{{ $p->birth_date?->format('d/m/Y') }}</td><td>{{ $p->age }}</td><td>{{ $p->address }}</td></tr>@endforeach</tbody>
        </table>
    @endif

    <div style="margin-top:40px; font-size:11px; color:#666;">
        <div style="float:right; text-align:center; width:220px;">
            <div>Merauke, {{ now()->translatedFormat('d F Y') }}</div>
            <div style="margin-top:60px; border-top:1px solid #333; padding-top:4px;">Petugas Posyandu</div>
        </div>
        <div style="clear:both;"></div>
    </div>
</body>
</html>

