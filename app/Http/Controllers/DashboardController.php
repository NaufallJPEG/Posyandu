<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Schedule;
use App\Models\ActivityLog;
use App\Models\ChildExamination;
use App\Models\PregnancyExamination;
use App\Models\ElderlyExamination;
use App\Models\Immunization;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnak = Patient::where('category', 'anak')->count();
        $totalIbuHamil = Patient::where('category', 'ibu_hamil')->count();
        $totalLansia = Patient::where('category', 'lansia')->count();

        $bulanIni = Carbon::now()->startOfMonth();
        $kunjunganBulanIni = ChildExamination::where('examination_date', '>=', $bulanIni)->count()
            + PregnancyExamination::where('examination_date', '>=', $bulanIni)->count()
            + ElderlyExamination::where('examination_date', '>=', $bulanIni)->count();

        $jadwalTerdekat = Schedule::where('date', '>=', Carbon::today())
            ->orderBy('date')->orderBy('time')->take(5)->get();
        $aktivitasTerbaru = ActivityLog::with('user', 'patient')->latest()->take(8)->get();

        $labels = [];
        $dataAnak = [];
        $dataIbu = [];
        $dataLansia = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $start = $m->copy()->startOfMonth();
            $end = $m->copy()->endOfMonth();
            $labels[] = $m->translatedFormat('M Y');
            $dataAnak[] = ChildExamination::whereBetween('examination_date', [$start, $end])->count();
            $dataIbu[] = PregnancyExamination::whereBetween('examination_date', [$start, $end])->count();
            $dataLansia[] = ElderlyExamination::whereBetween('examination_date', [$start, $end])->count();
        }

        $categoryChart = [
            'labels' => ['Anak/Balita', 'Ibu Hamil', 'Lansia'],
            'data' => [$totalAnak, $totalIbuHamil, $totalLansia],
        ];

        $visitChart = [
            'labels' => $labels,
            'anak' => $dataAnak,
            'ibu' => $dataIbu,
            'lansia' => $dataLansia,
        ];

        $totalImunisasi = Immunization::where('status', 'diberikan')->count();

        return view('dashboard', compact(
            'totalAnak', 'totalIbuHamil', 'totalLansia', 'kunjunganBulanIni',
            'jadwalTerdekat', 'aktivitasTerbaru', 'categoryChart', 'visitChart', 'totalImunisasi'
        ));
    }
}
