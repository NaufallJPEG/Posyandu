<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\ChildExamination;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ChildExaminationController extends Controller
{
    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'examination_date' => ['required', 'date'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:250'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'head_circumference' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['patient_id'] = $patient->id;
        $data['recorded_by'] = auth()->id();
        $exam = ChildExamination::create($data);
        ActivityLog::record('created', 'ChildExamination', $exam->id, null, $exam->toArray(), $patient->id, 'Menambah pemeriksaan anak: ' . $patient->name);
        return back()->with('success', 'Pemeriksaan anak berhasil dicatat.');
    }

    public function destroy(Patient $patient, ChildExamination $childExamination)
    {
        $old = $childExamination->toArray();
        $childExamination->delete();
        ActivityLog::record('deleted', 'ChildExamination', $old['id'], $old, null, $patient->id, 'Menghapus pemeriksaan anak: ' . $patient->name);
        return back()->with('success', 'Data pemeriksaan dihapus.');
    }
}
