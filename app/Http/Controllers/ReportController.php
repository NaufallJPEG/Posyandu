<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\ChildExamination;
use App\Models\PregnancyExamination;
use App\Models\ElderlyExamination;
use App\Models\Immunization;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        $category = $request->query('category', 'all');
        [$start, $end] = $this->monthRange($month);

        $data = $this->gather($category, $start, $end);
        $summary = [
            'anak' => Patient::where('category', 'anak')->count(),
            'ibu_hamil' => Patient::where('category', 'ibu_hamil')->count(),
            'lansia' => Patient::where('category', 'lansia')->count(),
            'imunisasi' => Immunization::whereBetween('administration_date', [$start, $end])->count(),
            'pemeriksaan' => $data['child']->count() + $data['pregnancy']->count() + $data['elderly']->count(),
        ];

        return view('reports.index', compact('month', 'category', 'data', 'summary', 'start', 'end'));
    }

    public function export(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        $category = $request->query('category', 'all');
        [$start, $end] = $this->monthRange($month);
        $data = $this->gather($category, $start, $end);

        $filename = "laporan-posyandu-{$month}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return new StreamedResponse(function () use ($data, $category, $month) {
            $out = fopen('php://output', 'w');
            // BOM for Excel
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['LAPORAN POSYANDU - SI-POS']);
            fputcsv($out, ['Periode', $month]);
            fputcsv($out, []);

            if (in_array($category, ['all', 'anak'])) {
                fputcsv($out, ['PEMERIKSAAN ANAK/BALITA']);
                fputcsv($out, ['Tanggal', 'Nama', 'NIK', 'TB (cm)', 'BB (kg)', 'Lingkar Kepala (cm)', 'Catatan']);
                foreach ($data['child'] as $r) {
                    fputcsv($out, [$r->examination_date->format('d/m/Y'), $r->patient->name ?? '-', $r->patient->nik ?? '-', $r->height, $r->weight, $r->head_circumference, $r->notes]);
                }
                fputcsv($out, []);
            }
            if (in_array($category, ['all', 'ibu_hamil'])) {
                fputcsv($out, ['PEMERIKSAAN IBU HAMIL']);
                fputcsv($out, ['Tanggal', 'Nama', 'NIK', 'Usia Kehamilan (mg)', 'BB (kg)', 'Tekanan Darah', 'Catatan']);
                foreach ($data['pregnancy'] as $r) {
                    fputcsv($out, [$r->examination_date->format('d/m/Y'), $r->patient->name ?? '-', $r->patient->nik ?? '-', $r->gestational_age, $r->weight, $r->blood_pressure, $r->notes]);
                }
                fputcsv($out, []);
            }
            if (in_array($category, ['all', 'lansia'])) {
                fputcsv($out, ['PEMERIKSAAN LANSIA']);
                fputcsv($out, ['Tanggal', 'Nama', 'NIK', 'TB (cm)', 'BB (kg)', 'Tekanan Darah', 'Keluhan', 'Catatan']);
                foreach ($data['elderly'] as $r) {
                    fputcsv($out, [$r->examination_date->format('d/m/Y'), $r->patient->name ?? '-', $r->patient->nik ?? '-', $r->height, $r->weight, $r->blood_pressure, $r->complaints, $r->notes]);
                }
                fputcsv($out, []);
            }
            if (in_array($category, ['all', 'imunisasi'])) {
                fputcsv($out, ['DATA IMUNISASI']);
                fputcsv($out, ['Tanggal', 'Nama Pasien', 'NIK', 'Vaksin', 'Dosis', 'Status', 'Petugas']);
                foreach ($data['immunizations'] as $r) {
                    fputcsv($out, [$r->administration_date->format('d/m/Y'), $r->patient->name ?? '-', $r->patient->nik ?? '-', $r->vaccine_name, $r->dose_number, $r->statusLabel(), $r->officer->name ?? '-']);
                }
                fputcsv($out, []);
            }
            if (in_array($category, ['all', 'pasien'])) {
                fputcsv($out, ['DATA PASIEN']);
                fputcsv($out, ['NIK', 'Nama', 'Kategori', 'Jenis Kelamin', 'Tanggal Lahir', 'Umur', 'Alamat', 'Telepon']);
                foreach ($data['patients'] as $p) {
                    fputcsv($out, [$p->nik, $p->name, $p->categoryLabel(), $p->genderLabel(), $p->birth_date?->format('d/m/Y'), $p->age, $p->address, $p->phone]);
                }
            }
            fclose($out);
        }, 200, $headers);
    }

    public function print(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        $category = $request->query('category', 'all');
        [$start, $end] = $this->monthRange($month);
        $data = $this->gather($category, $start, $end);
        return view('reports.print', compact('month', 'category', 'data', 'start', 'end'));
    }

    private function monthRange(string $month): array
    {
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        return [$start, $end];
    }

    private function gather(string $category, $start, $end): array
    {
        $child = in_array($category, ['all', 'anak'])
            ? ChildExamination::with('patient')->whereBetween('examination_date', [$start, $end])->orderBy('examination_date')->get()
            : collect();
        $pregnancy = in_array($category, ['all', 'ibu_hamil'])
            ? PregnancyExamination::with('patient')->whereBetween('examination_date', [$start, $end])->orderBy('examination_date')->get()
            : collect();
        $elderly = in_array($category, ['all', 'lansia'])
            ? ElderlyExamination::with('patient')->whereBetween('examination_date', [$start, $end])->orderBy('examination_date')->get()
            : collect();
        $immunizations = in_array($category, ['all', 'imunisasi'])
            ? Immunization::with(['patient', 'officer'])->whereBetween('administration_date', [$start, $end])->orderBy('administration_date')->get()
            : collect();
        $patients = in_array($category, ['all', 'pasien'])
            ? Patient::orderBy('category')->orderBy('name')->get()
            : collect();

        return compact('child', 'pregnancy', 'elderly', 'immunizations', 'patients');
    }
}
