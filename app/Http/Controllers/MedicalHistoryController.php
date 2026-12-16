<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\MedicalHistory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class MedicalHistoryController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $histories = MedicalHistory::with(['patient', 'recorder'])
            ->when($q, function ($query) use ($q) {
                $query->where('disease_name', 'like', "%{$q}%")
                    ->orWhere('allergy', 'like', "%{$q}%")
                    ->orWhereHas('patient', fn($p) => $p->where('name', 'like', "%{$q}%"));
            })
            ->orderByDesc('recorded_date')
            ->paginate(15)->withQueryString();
        return view('medical_histories.index', compact('histories', 'q'));
    }

    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'disease_name' => ['required', 'string', 'max:150'],
            'allergy' => ['nullable', 'string', 'max:150'],
            'recorded_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['patient_id'] = $patient->id;
        $data['recorded_by'] = auth()->id();
        $history = MedicalHistory::create($data);
        ActivityLog::record('created', 'MedicalHistory', $history->id, null, $history->toArray(), $patient->id, 'Menambah riwayat penyakit untuk ' . $patient->name);
        return back()->with('success', 'Riwayat penyakit berhasil dicatat.');
    }

    public function destroy(Patient $patient, MedicalHistory $medicalHistory)
    {
        $old = $medicalHistory->toArray();
        $medicalHistory->delete();
        ActivityLog::record('deleted', 'MedicalHistory', $old['id'], $old, null, $patient->id, 'Menghapus riwayat penyakit pasien: ' . $patient->name);
        return back()->with('success', 'Riwayat penyakit dihapus.');
    }
}
