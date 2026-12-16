<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\ElderlyExamination;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ElderlyExaminationController extends Controller
{
    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'examination_date' => ['required', 'date'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:250'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'blood_pressure' => ['nullable', 'string', 'max:20'],
            'complaints' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['patient_id'] = $patient->id;
        $data['recorded_by'] = auth()->id();
        $exam = ElderlyExamination::create($data);
        ActivityLog::record('created', 'ElderlyExamination', $exam->id, null, $exam->toArray(), $patient->id, 'Menambah pemeriksaan lansia: ' . $patient->name);
        return back()->with('success', 'Pemeriksaan lansia berhasil dicatat.');
    }

    public function destroy(Patient $patient, ElderlyExamination $elderlyExamination)
    {
        $old = $elderlyExamination->toArray();
        $elderlyExamination->delete();
        ActivityLog::record('deleted', 'ElderlyExamination', $old['id'], $old, null, $patient->id, 'Menghapus pemeriksaan lansia: ' . $patient->name);
        return back()->with('success', 'Data pemeriksaan dihapus.');
    }
}
