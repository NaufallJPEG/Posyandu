<?php

namespace App\Http\Controllers;

use App\Models\Immunization;
use App\Models\Patient;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ImmunizationController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $status = $request->query('status');
        $immunizations = Immunization::with(['patient', 'officer'])
            ->when($q, function ($query) use ($q) {
                $query->where('vaccine_name', 'like', "%{$q}%")
                    ->orWhereHas('patient', fn($p) => $p->where('name', 'like', "%{$q}%"));
            })
            ->when($status, fn($query) => $query->where('status', $status))
            ->orderByDesc('administration_date')
            ->paginate(15)->withQueryString();

        $summary = Immunization::selectRaw('vaccine_name, COUNT(*) as total, SUM(CASE WHEN status="diberikan" THEN 1 ELSE 0 END) as diberikan')
            ->groupBy('vaccine_name')->orderBy('vaccine_name')->get();

        return view('immunizations.index', compact('immunizations', 'q', 'status', 'summary'));
    }

    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'vaccine_name' => ['required', 'string', 'max:100'],
            'dose_number' => ['required', 'integer', 'min:1', 'max:10'],
            'administration_date' => ['required', 'date'],
            'status' => ['required', 'in:diberikan,terjadwal,tertunda'],
            'next_schedule_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['patient_id'] = $patient->id;
        $data['officer_id'] = auth()->id();
        $imm = Immunization::create($data);
        ActivityLog::record('created', 'Immunization', $imm->id, null, $imm->toArray(), $patient->id, 'Menambah imunisasi ' . $imm->vaccine_name . ' untuk ' . $patient->name);
        return back()->with('success', 'Data imunisasi berhasil dicatat.');
    }

    public function destroy(Patient $patient, Immunization $immunization)
    {
        $old = $immunization->toArray();
        $immunization->delete();
        ActivityLog::record('deleted', 'Immunization', $old['id'], $old, null, $patient->id, 'Menghapus data imunisasi pasien: ' . $patient->name);
        return back()->with('success', 'Data imunisasi dihapus.');
    }
}
