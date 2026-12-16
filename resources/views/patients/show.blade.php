@extends('layouts.app')
@section('title', 'Detail Pasien')
@section('page_title', 'Detail Pasien')
@section('page_subtitle', 'Biodata dan riwayat pemeriksaan pasien')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        @if($patient->photo)
            <img src="{{ asset('storage/'.$patient->photo) }}" class="avatar-lg" style="object-fit:cover;" alt="Foto">
        @else
            <div class="avatar-lg">{{ strtoupper(mb_substr($patient->name,0,1)) }}</div>
        @endif
        <div>
            <h2 class="title mb-1">{{ $patient->name }}</h2>
            <div class="d-flex gap-2 flex-wrap align-items-center">
                @php $badge = match($patient->category){'anak'=>'badge-anak','ibu_hamil'=>'badge-ibu','lansia'=>'badge-lansia',default=>'bg-secondary'}; @endphp
                <span class="badge-cat {{ $badge }}">{{ $patient->categoryLabel() }}</span>
                <span style="font-size:13px; color:#6c7a89;">NIK: {{ $patient->nik }}</span>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="{{ route('patients.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        @if(auth()->user()->canManage())
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-brand"><i class="bi bi-pencil me-1"></i> Edit Biodata</a>
        @endif
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-person-vcard text-success me-2"></i>Biodata Pasien</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-6 col-md-3"><div class="detail-label">Nama Lengkap</div><div class="detail-value">{{ $patient->name }}</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">NIK</div><div class="detail-value">{{ $patient->nik }}</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Jenis Kelamin</div><div class="detail-value">{{ $patient->genderLabel() }}</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Tanggal Lahir</div><div class="detail-value">{{ $patient->birth_date?->format('d/m/Y') }}</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Umur</div><div class="detail-value">{{ $patient->age_label }}</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Kategori</div><div class="detail-value">{{ $patient->categoryLabel() }}</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">No. Telepon</div><div class="detail-value">{{ $patient->phone ?: '-' }}</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Alamat</div><div class="detail-value">{{ $patient->address ?: '-' }}</div></div>
        </div>
    </div>
</div>

@if($patient->category === 'anak')
{{-- PEMERIKSAAN ANAK --}}
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up-arrow text-success me-2"></i>Grafik Pertumbuhan</div>
            <div class="card-body">
                @if($patient->childExaminations->count() > 0)
                    <canvas id="growthChart" height="140"></canvas>
                @else
                    <div class="empty-state py-4"><i class="bi bi-graph-up"></i><div>Belum ada data pemeriksaan untuk ditampilkan.</div></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-plus-circle text-success me-2"></i>Tambah Pemeriksaan Anak</div>
            <div class="card-body">
                @if(auth()->user()->canManage())
                <form action="{{ route('child-examinations.store', $patient) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12"><label class="form-label">Tanggal Pemeriksaan *</label><input type="date" name="examination_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-4"><label class="form-label">TB (cm)</label><input type="number" step="0.1" name="height" class="form-control" placeholder="cm"></div>
                        <div class="col-4"><label class="form-label">BB (kg)</label><input type="number" step="0.01" name="weight" class="form-control" placeholder="kg"></div>
                        <div class="col-4"><label class="form-label">LK (cm)</label><input type="number" step="0.1" name="head_circumference" class="form-control" placeholder="cm"></div>
                        <div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="2" placeholder="Catatan pemeriksaan"></textarea></div>
                        <div class="col-12"><button class="btn btn-brand w-100">Simpan Pemeriksaan</button></div>
                    </div>
                </form>
                @else
                    <p class="text-muted mb-0">Anda tidak memiliki akses untuk menambah pemeriksaan.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-clock-history text-success me-2"></i>Riwayat Pemeriksaan Anak</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Tanggal</th><th>TB (cm)</th><th>BB (kg)</th><th>Lingkar Kepala (cm)</th><th>Catatan</th><th>Petugas</th><th></th></tr></thead>
                <tbody>
                    @forelse($patient->childExaminations as $ex)
                    <tr>
                        <td style="white-space:nowrap;">{{ $ex->examination_date->format('d/m/Y') }}</td>
                        <td>{{ $ex->height ?? '-' }}</td>
                        <td>{{ $ex->weight ?? '-' }}</td>
                        <td>{{ $ex->head_circumference ?? '-' }}</td>
                        <td>{{ $ex->notes ?: '-' }}</td>
                        <td style="font-size:13px;color:#6c7a89;">{{ $ex->recorder->name ?? '-' }}</td>
                        <td class="text-end">
                            @if(auth()->user()->canManage())
                            <form action="{{ route('child-examinations.destroy', [$patient, $ex]) }}" method="POST" id="del-ce-{{ $ex->id }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('del-ce-{{ $ex->id }}','pemeriksaan ini')"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pemeriksaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@if($patient->category === 'ibu_hamil')
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-plus-circle text-success me-2"></i>Tambah Pemeriksaan Ibu Hamil</div>
            <div class="card-body">
                @if(auth()->user()->canManage())
                <form action="{{ route('pregnancy-examinations.store', $patient) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Tanggal Pemeriksaan *</label><input type="date" name="examination_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-6"><label class="form-label">Usia Kehamilan (mg)</label><input type="number" name="gestational_age" class="form-control" placeholder="minggu"></div>
                        <div class="col-6"><label class="form-label">BB (kg)</label><input type="number" step="0.01" name="weight" class="form-control"></div>
                        <div class="col-6"><label class="form-label">Tekanan Darah</label><input type="text" name="blood_pressure" class="form-control" placeholder="120/80"></div>
                        <div class="col-6"><label class="form-label">HPHT</label><input type="date" name="hpht" class="form-control"></div>
                        <div class="col-6"><label class="form-label">Perkiraan Persalinan</label><input type="date" name="estimated_delivery_date" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Jadwal Berikutnya</label><input type="date" name="next_visit_date" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                        <div class="col-12"><button class="btn btn-brand w-100">Simpan Pemeriksaan</button></div>
                    </div>
                </form>
                @else
                    <p class="text-muted mb-0">Anda tidak memiliki akses untuk menambah pemeriksaan.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-clock-history text-success me-2"></i>Riwayat Pemeriksaan Ibu Hamil</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Tanggal</th><th>UK (mg)</th><th>BB</th><th>TD</th><th>HPHT</th><th>HPL</th><th>Catatan</th><th></th></tr></thead>
                        <tbody>
                            @forelse($patient->pregnancyExaminations as $ex)
                            <tr>
                                <td style="white-space:nowrap;">{{ $ex->examination_date->format('d/m/Y') }}</td>
                                <td>{{ $ex->gestational_age ?? '-' }}</td>
                                <td>{{ $ex->weight ?? '-' }}</td>
                                <td>{{ $ex->blood_pressure ?? '-' }}</td>
                                <td>{{ $ex->hpht?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $ex->estimated_delivery_date?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($ex->notes, 30) ?: '-' }}</td>
                                <td class="text-end">
                                    @if(auth()->user()->canManage())
                                    <form action="{{ route('pregnancy-examinations.destroy', [$patient, $ex]) }}" method="POST" id="del-pe-{{ $ex->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('del-pe-{{ $ex->id }}','pemeriksaan ini')"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada riwayat pemeriksaan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if($patient->category === 'lansia')
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-plus-circle text-success me-2"></i>Tambah Pemeriksaan Lansia</div>
            <div class="card-body">
                @if(auth()->user()->canManage())
                <form action="{{ route('elderly-examinations.store', $patient) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12"><label class="form-label">Tanggal Pemeriksaan *</label><input type="date" name="examination_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-4"><label class="form-label">TB (cm)</label><input type="number" step="0.1" name="height" class="form-control"></div>
                        <div class="col-4"><label class="form-label">BB (kg)</label><input type="number" step="0.01" name="weight" class="form-control"></div>
                        <div class="col-4"><label class="form-label">Tekanan Darah</label><input type="text" name="blood_pressure" class="form-control" placeholder="120/80"></div>
                        <div class="col-12"><label class="form-label">Keluhan</label><textarea name="complaints" class="form-control" rows="2" placeholder="Keluhan yang dirasakan"></textarea></div>
                        <div class="col-12"><label class="form-label">Catatan Petugas</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                        <div class="col-12"><button class="btn btn-brand w-100">Simpan Pemeriksaan</button></div>
                    </div>
                </form>
                @else
                    <p class="text-muted mb-0">Anda tidak memiliki akses untuk menambah pemeriksaan.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-clock-history text-success me-2"></i>Riwayat Pemeriksaan Lansia</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Tanggal</th><th>TB</th><th>BB</th><th>TD</th><th>Keluhan</th><th>Catatan</th><th></th></tr></thead>
                        <tbody>
                            @forelse($patient->elderlyExaminations as $ex)
                            <tr>
                                <td style="white-space:nowrap;">{{ $ex->examination_date->format('d/m/Y') }}</td>
                                <td>{{ $ex->height ?? '-' }}</td>
                                <td>{{ $ex->weight ?? '-' }}</td>
                                <td>{{ $ex->blood_pressure ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($ex->complaints, 25) ?: '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($ex->notes, 25) ?: '-' }}</td>
                                <td class="text-end">
                                    @if(auth()->user()->canManage())
                                    <form action="{{ route('elderly-examinations.destroy', [$patient, $ex]) }}" method="POST" id="del-ee-{{ $ex->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('del-ee-{{ $ex->id }}','pemeriksaan ini')"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pemeriksaan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- IMUNISASI --}}
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-shield-plus text-success me-2"></i>Tambah Data Imunisasi</div>
            <div class="card-body">
                @if(auth()->user()->canManage())
                <form action="{{ route('immunizations.store', $patient) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-8"><label class="form-label">Nama Vaksin *</label><input type="text" name="vaccine_name" class="form-control" placeholder="Contoh: Polio, BCG" required></div>
                        <div class="col-4"><label class="form-label">Dosis Ke- *</label><input type="number" name="dose_number" class="form-control" min="1" value="1" required></div>
                        <div class="col-6"><label class="form-label">Tanggal Pemberian *</label><input type="date" name="administration_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-6"><label class="form-label">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="diberikan">Diberikan</option>
                                <option value="terjadwal">Terjadwal</option>
                                <option value="tertunda">Tertunda</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Jadwal Berikutnya</label><input type="date" name="next_schedule_date" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Catatan</label><input type="text" name="notes" class="form-control" placeholder="Catatan (opsional)"></div>
                        <div class="col-12"><button class="btn btn-brand w-100">Simpan Imunisasi</button></div>
                    </div>
                </form>
                @else
                    <p class="text-muted mb-0">Anda tidak memiliki akses untuk menambah data imunisasi.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-shield-check text-success me-2"></i>Riwayat Imunisasi</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Tanggal</th><th>Vaksin</th><th>Dosis</th><th>Status</th><th>Petugas</th><th></th></tr></thead>
                        <tbody>
                            @forelse($patient->immunizations as $im)
                            <tr>
                                <td style="white-space:nowrap;">{{ $im->administration_date->format('d/m/Y') }}</td>
                                <td class="fw-semibold">{{ $im->vaccine_name }}</td>
                                <td>Ke-{{ $im->dose_number }}</td>
                                <td>
                                    @php $sc = match($im->status){'diberikan'=>'success','terjadwal'=>'primary','tertunda'=>'warning',default=>'secondary'}; @endphp
                                    <span class="badge text-bg-{{ $sc }}">{{ $im->statusLabel() }}</span>
                                </td>
                                <td style="font-size:13px;color:#6c7a89;">{{ $im->officer->name ?? '-' }}</td>
                                <td class="text-end">
                                    @if(auth()->user()->canManage())
                                    <form action="{{ route('immunizations.destroy', [$patient, $im]) }}" method="POST" id="del-im-{{ $im->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('del-im-{{ $im->id }}','data imunisasi ini')"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data imunisasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- RIWAYAT PENYAKIT --}}
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-journal-plus text-success me-2"></i>Tambah Riwayat Penyakit / Alergi</div>
            <div class="card-body">
                @if(auth()->user()->canManage())
                <form action="{{ route('medical-histories.store', $patient) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12"><label class="form-label">Nama Penyakit / Kondisi *</label><input type="text" name="disease_name" class="form-control" placeholder="Contoh: ISPA, Demam" required></div>
                        <div class="col-6"><label class="form-label">Alergi</label><input type="text" name="allergy" class="form-control" placeholder="Jika ada"></div>
                        <div class="col-6"><label class="form-label">Tanggal Pencatatan *</label><input type="date" name="recorded_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan"></textarea></div>
                        <div class="col-12"><button class="btn btn-brand w-100">Simpan Riwayat</button></div>
                    </div>
                </form>
                @else
                    <p class="text-muted mb-0">Anda tidak memiliki akses untuk menambah riwayat.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-journal-medical text-success me-2"></i>Riwayat Penyakit & Alergi</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Tanggal</th><th>Penyakit/Kondisi</th><th>Alergi</th><th>Catatan</th><th></th></tr></thead>
                        <tbody>
                            @forelse($patient->medicalHistories as $mh)
                            <tr>
                                <td style="white-space:nowrap;">{{ $mh->recorded_date->format('d/m/Y') }}</td>
                                <td class="fw-semibold">{{ $mh->disease_name }}</td>
                                <td>{{ $mh->allergy ?: '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($mh->notes, 35) ?: '-' }}</td>
                                <td class="text-end">
                                    @if(auth()->user()->canManage())
                                    <form action="{{ route('medical-histories.destroy', [$patient, $mh]) }}" method="POST" id="del-mh-{{ $mh->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('del-mh-{{ $mh->id }}','riwayat ini')"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat penyakit.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if($patient->category === 'anak' && $patient->childExaminations->count() > 0)
@push('scripts')
<script>
    const gctx = document.getElementById('growthChart');
    const exams = @json($patient->childExaminations->sortBy('examination_date')->values()->map(fn($e)=>['date'=>$e->examination_date->format('d/m/Y'),'height'=>$e->height,'weight'=>$e->weight]));
    new Chart(gctx, {
        type: 'line',
        data: {
            labels: exams.map(e => e.date),
            datasets: [
                { label: 'Berat Badan (kg)', data: exams.map(e => e.weight), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.08)', tension: .3, fill: true, yAxisID: 'y' },
                { label: 'Tinggi Badan (cm)', data: exams.map(e => e.height), borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.06)', tension: .3, fill: true, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { type: 'linear', position: 'left', title: { display: true, text: 'BB (kg)' } },
                y1: { type: 'linear', position: 'right', title: { display: true, text: 'TB (cm)' }, grid: { drawOnChartArea: false } }
            }
        }
    });
</script>
@endpush
@endif
