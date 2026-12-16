<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Patient;
use App\Models\ChildExamination;
use App\Models\PregnancyExamination;
use App\Models\ElderlyExamination;
use App\Models\Immunization;
use App\Models\MedicalHistory;
use App\Models\Schedule;
use App\Models\WebsiteSetting;
use App\Models\ActivityLog;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Posyandu',
            'email' => 'admin@posyandu.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081200000001',
        ]);

        $kader = User::create([
            'name' => 'Kader Posyandu Flamboyan',
            'email' => 'kader@posyandu.id',
            'password' => Hash::make('password'),
            'role' => 'kader',
            'phone' => '081200000002',
        ]);

        $petugas = User::create([
            'name' => 'Petugas Puskesmas',
            'email' => 'petugas@posyandu.id',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'phone' => '081200000003',
        ]);

        WebsiteSetting::create([
            'background_position' => 'center',
            'background_size' => 'cover',
            'overlay_opacity' => 20,
        ]);

        // ====== ANAK / BALITA ======
        $anak1 = Patient::create([
            'nik' => '9101011501220001',
            'name' => 'Nataniel Wamang',
            'gender' => 'L',
            'birth_date' => '2022-01-15',
            'address' => 'Kampung Bambu Pemali, Merauke',
            'phone' => '081234500101',
            'category' => 'anak',
        ]);
        $anak2 = Patient::create([
            'nik' => '9101014503230002',
            'name' => 'Maria Kogoya',
            'gender' => 'P',
            'birth_date' => '2023-03-05',
            'address' => 'Kampung Bambu Pemali, Merauke',
            'phone' => '081234500102',
            'category' => 'anak',
        ]);
        $anak3 = Patient::create([
            'nik' => '9101012008210003',
            'name' => 'Yusuf Mahuze',
            'gender' => 'L',
            'birth_date' => '2021-08-20',
            'address' => 'Kampung Seringgu Jaya, Merauke',
            'phone' => '081234500103',
            'category' => 'anak',
        ]);
        $anak4 = Patient::create([
            'nik' => '9101016011240004',
            'name' => 'Agnes Ndiken',
            'gender' => 'P',
            'birth_date' => '2024-11-10',
            'address' => 'Kampung Bambu Pemali, Merauke',
            'phone' => '081234500104',
            'category' => 'anak',
        ]);

        // ====== IBU HAMIL ======
        $ibu1 = Patient::create([
            'nik' => '9101015507980005',
            'name' => 'Yohana Gebze',
            'gender' => 'P',
            'birth_date' => '1998-07-15',
            'address' => 'Kampung Bambu Pemali, Merauke',
            'phone' => '081234500201',
            'category' => 'ibu_hamil',
        ]);
        $ibu2 = Patient::create([
            'nik' => '9101014206000006',
            'name' => 'Helena Basik-Basik',
            'gender' => 'P',
            'birth_date' => '2000-06-02',
            'address' => 'Kampung Domande, Merauke',
            'phone' => '081234500202',
            'category' => 'ibu_hamil',
        ]);

        // ====== LANSIA ======
        $lansia1 = Patient::create([
            'nik' => '9101011010550007',
            'name' => 'Markus Kaize',
            'gender' => 'L',
            'birth_date' => '1955-10-10',
            'address' => 'Kampung Bambu Pemali, Merauke',
            'phone' => '081234500301',
            'category' => 'lansia',
        ]);
        $lansia2 = Patient::create([
            'nik' => '9101015008600008',
            'name' => 'Rosa Mahuze',
            'gender' => 'P',
            'birth_date' => '1960-08-25',
            'address' => 'Kampung Bambu Pemali, Merauke',
            'phone' => '081234500302',
            'category' => 'lansia',
        ]);

        // ====== PEMERIKSAAN ANAK (riwayat beberapa bulan) ======
        $childExams = [
            [$anak1, '2026-10-13', 92.0, 13.2, 48.0, 'Sehat, nafsu makan baik.'],
            [$anak1, '2026-11-10', 93.0, 13.6, 48.2, 'Pertumbuhan sesuai umur.'],
            [$anak1, '2026-12-14', 94.5, 14.1, 48.5, 'Penimbangan rutin bulan Desember.'],
            [$anak2, '2026-10-13', 78.0, 9.8, 46.0, 'Aktif, imunisasi dilengkapi.'],
            [$anak2, '2026-11-10', 79.5, 10.2, 46.2, 'Berat naik stabil.'],
            [$anak2, '2026-12-14', 81.0, 10.6, 46.5, 'Sehat.'],
            [$anak3, '2026-11-10', 99.0, 15.0, 49.0, 'Pemeriksaan rutin.'],
            [$anak3, '2026-12-14', 100.5, 15.4, 49.0, 'Kondisi baik.'],
            [$anak4, '2026-11-10', 60.0, 6.2, 41.0, 'Balita baru terdaftar.'],
            [$anak4, '2026-12-14', 62.0, 6.8, 41.5, 'BB naik, ASI eksklusif.'],
        ];
        foreach ($childExams as [$p, $date, $h, $w, $hc, $note]) {
            ChildExamination::create([
                'patient_id' => $p->id,
                'examination_date' => $date,
                'height' => $h,
                'weight' => $w,
                'head_circumference' => $hc,
                'notes' => $note,
                'recorded_by' => $kader->id,
            ]);
        }

        // ====== PEMERIKSAAN IBU HAMIL ======
        PregnancyExamination::create([
            'patient_id' => $ibu1->id,
            'examination_date' => '2026-11-10',
            'gestational_age' => 24,
            'weight' => 58.5,
            'blood_pressure' => '110/70',
            'hpht' => '2026-05-20',
            'estimated_delivery_date' => '2027-02-24',
            'next_visit_date' => '2026-12-14',
            'notes' => 'Kondisi ibu dan janin baik.',
            'recorded_by' => $petugas->id,
        ]);
        PregnancyExamination::create([
            'patient_id' => $ibu1->id,
            'examination_date' => '2026-12-14',
            'gestational_age' => 28,
            'weight' => 60.0,
            'blood_pressure' => '112/72',
            'hpht' => '2026-05-20',
            'estimated_delivery_date' => '2027-02-24',
            'next_visit_date' => '2027-01-12',
            'notes' => 'Kontrol rutin, dianjurkan tetap konsumsi tablet tambah darah.',
            'recorded_by' => $petugas->id,
        ]);
        PregnancyExamination::create([
            'patient_id' => $ibu2->id,
            'examination_date' => '2026-12-14',
            'gestational_age' => 16,
            'weight' => 52.0,
            'blood_pressure' => '108/68',
            'hpht' => '2026-08-20',
            'estimated_delivery_date' => '2027-05-27',
            'next_visit_date' => '2027-01-12',
            'notes' => 'Pemeriksaan pertama di Posyandu Melati.',
            'recorded_by' => $petugas->id,
        ]);

        // ====== PEMERIKSAAN LANSIA ======
        ElderlyExamination::create([
            'patient_id' => $lansia1->id,
            'examination_date' => '2026-11-10',
            'height' => 162.0,
            'weight' => 60.0,
            'blood_pressure' => '135/85',
            'complaints' => 'Pegel di lutut',
            'notes' => 'Dianjurkan olahraga ringan.',
            'recorded_by' => $petugas->id,
        ]);
        ElderlyExamination::create([
            'patient_id' => $lansia1->id,
            'examination_date' => '2026-12-14',
            'height' => 162.0,
            'weight' => 59.5,
            'blood_pressure' => '130/80',
            'complaints' => 'Keluhan berkurang',
            'notes' => 'Kontrol rutin.',
            'recorded_by' => $petugas->id,
        ]);
        ElderlyExamination::create([
            'patient_id' => $lansia2->id,
            'examination_date' => '2026-12-14',
            'height' => 150.0,
            'weight' => 54.0,
            'blood_pressure' => '140/90',
            'complaints' => 'Pusing kadang-kadang',
            'notes' => 'Disarankan cek tekanan darah rutin dan kurangi garam.',
            'recorded_by' => $petugas->id,
        ]);

        // ====== IMUNISASI ======
        $imuns = [
            [$anak1, 'BCG', 1, '2022-02-10', 'diberikan', null],
            [$anak1, 'Polio', 1, '2022-02-10', 'diberikan', null],
            [$anak1, 'Polio', 2, '2022-03-10', 'diberikan', null],
            [$anak1, 'DPT-HB-Hib', 1, '2022-03-10', 'diberikan', null],
            [$anak1, 'Campak', 1, '2023-01-15', 'diberikan', null],
            [$anak2, 'BCG', 1, '2023-04-05', 'diberikan', null],
            [$anak2, 'Polio', 1, '2023-04-05', 'diberikan', null],
            [$anak2, 'Polio', 2, '2023-05-10', 'diberikan', null],
            [$anak2, 'DPT-HB-Hib', 1, '2023-05-10', 'diberikan', null],
            [$anak3, 'Campak', 1, '2022-09-20', 'diberikan', null],
            [$anak3, 'Polio', 3, '2022-06-15', 'diberikan', null],
            [$anak4, 'BCG', 1, '2024-12-01', 'diberikan', null],
            [$anak4, 'Polio', 1, '2024-12-01', 'diberikan', null],
            [$anak4, 'Polio', 2, '2025-01-15', 'terjadwal', '2025-01-15'],
        ];
        foreach ($imuns as [$p, $vac, $dose, $date, $status, $next]) {
            Immunization::create([
                'patient_id' => $p->id,
                'vaccine_name' => $vac,
                'dose_number' => $dose,
                'administration_date' => $date,
                'officer_id' => $kader->id,
                'status' => $status,
                'next_schedule_date' => $next,
                'notes' => null,
            ]);
        }

        // ====== RIWAYAT PENYAKIT ======
        MedicalHistory::create(['patient_id' => $anak1->id, 'disease_name' => 'ISPA', 'allergy' => null, 'recorded_date' => '2026-09-05', 'notes' => 'Sembuh setelah pengobatan di Puskesmas.', 'recorded_by' => $petugas->id]);
        MedicalHistory::create(['patient_id' => $anak3->id, 'disease_name' => 'Diare', 'allergy' => null, 'recorded_date' => '2026-08-12', 'notes' => 'Dianjurkan jaga kebersihan makanan.', 'recorded_by' => $petugas->id]);
        MedicalHistory::create(['patient_id' => $lansia2->id, 'disease_name' => 'Hipertensi', 'allergy' => 'Obat sulfa', 'recorded_date' => '2026-06-01', 'notes' => 'Kontrol tekanan darah rutin.', 'recorded_by' => $petugas->id]);

        // ====== JADWAL ======
        // Dates around "now" (2026-12) so they feel current to the seeded context
        Schedule::create(['title' => 'Posyandu Flamboyan - Layanan Balita/Ibu Hamil/Lansia', 'date' => '2026-12-14', 'time' => '08:00', 'location' => 'Bambu Pemali, Merauke', 'description' => 'Kegiatan 14 Des 2026 (08.00 WIT). Pendataan/pelayanan balita, ibu hamil, lansia. Angka hadir tercatat: 70 (per formulir sasaran, perlu konfirmasi; wawancara: ~30/kegiatan).']);
        Schedule::create(['title' => 'Posyandu Rutin Bulanan (Balita & Ibu Hamil)', 'date' => '2027-01-12', 'time' => '08:00', 'location' => 'Bambu Pemali, Merauke', 'description' => 'Jadwal bulanan. Pengingat via WhatsApp/telepon dan kunjungan kader ke rumah.']);
        Schedule::create(['title' => 'Posyandu Lansia (2x sebulan)', 'date' => '2027-01-26', 'time' => '08:00', 'location' => 'Bambu Pemali, Merauke', 'description' => 'Jadwal lansia (2 kali sebulan). Pemeriksaan kesehatan dasar, timbang, ukur, vitamin/obat, penyuluhan.']);
        Schedule::create(['title' => 'Posyandu Lansia (2x sebulan) - Sesi 2', 'date' => '2027-02-09', 'time' => '08:00', 'location' => 'Bambu Pemali, Merauke', 'description' => 'Sesi kedua bulanan untuk lansia.']);

        // ====== ACTIVITY LOGS ======
        ActivityLog::create(['user_id' => $admin->id, 'action' => 'seeded', 'entity_type' => 'System', 'description' => 'Data awal sistem SI-POS dibuat (berdasarkan data Posyandu Flamboyan, Bambu Pemali, Merauke).']);
        ActivityLog::create(['user_id' => $kader->id, 'action' => 'created', 'entity_type' => 'Patient', 'patient_id' => $anak1->id, 'description' => 'Menambah pasien: Nataniel Wamang']);
        ActivityLog::create(['user_id' => $kader->id, 'action' => 'created', 'entity_type' => 'ChildExamination', 'patient_id' => $anak1->id, 'description' => 'Menambah pemeriksaan anak: Nataniel Wamang']);
    }
}


