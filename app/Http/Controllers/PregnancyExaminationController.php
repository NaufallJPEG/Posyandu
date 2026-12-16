<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PregnancyExamination;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PregnancyExaminationController extends Controller
{
    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'examination_date' => ['required', 'date'],
            'gestational_age' => ['nullable', 'integer', 'min:0', 'max:45'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'blood_pressure' => ['nullable', 'string', 'max:20'],
            'hpht' => ['nullable', 'date'],
            'estimated_delivery_date' => ['nullable', 'date'],
            'next_visit_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['patient_id'] = $patient->id;
        $data['recorded_by'] = auth()->id();
        $exam = PregnancyExamination::create($data);
        ActivityLog::record('created', 'PregnancyExamination', $exam->id, null, $exam->toArray(), $patient->id, 'Menambah pemeriksaan ibu hamil: ' . $patient->name);
        return back()->with('success', 'Pemeriksaan ibu hamil berhasil dicatat.');
    }

    public function destroy(Patient $patient, PregnancyExamination $pregnancyExamination)
    {
        $old = $pregnancyExamination->toArray();
        $pregnancyExamination->delete();
        ActivityLog::record('deleted', 'PregnancyExamination', $old['id'], $old, null, $patient->id, 'Menghapus pemeriksaan ibu hamil: ' . $patient->name);
        return back()->with('success', 'Data pemeriksaan dihapus.');
    }
}
