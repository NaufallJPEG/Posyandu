<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $category = $request->query('category') ?? $request->route('category');

        $patients = Patient::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('name', 'like', "%{$q}%")
                        ->orWhere('nik', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%");
                });
            })
            ->when($category, fn($query) => $query->where('category', $category))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients', 'q', 'category'));
    }

    public function create()
    {
        $patient = new Patient();
        return view('patients.form', compact('patient'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('patients', 'public');
        }
        $patient = Patient::create($data);
        ActivityLog::record('created', 'Patient', $patient->id, null, $patient->toArray(), $patient->id, 'Menambah pasien: ' . $patient->name);
        return redirect()->route('patients.show', $patient)->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'childExaminations.recorder',
            'pregnancyExaminations.recorder',
            'elderlyExaminations.recorder',
            'immunizations.officer',
            'medicalHistories.recorder',
        ]);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.form', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $old = $patient->toArray();
        $data = $this->validateData($request, $patient->id);
        if ($request->hasFile('photo')) {
            if ($patient->photo) Storage::disk('public')->delete($patient->photo);
            $data['photo'] = $request->file('photo')->store('patients', 'public');
        }
        $patient->update($data);
        ActivityLog::record('updated', 'Patient', $patient->id, $old, $patient->fresh()->toArray(), $patient->id, 'Memperbarui pasien: ' . $patient->name);
        return redirect()->route('patients.show', $patient)->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient)
    {
        $old = $patient->toArray();
        $name = $patient->name;
        if ($patient->photo) Storage::disk('public')->delete($patient->photo);
        $patient->delete();
        ActivityLog::record('deleted', 'Patient', $old['id'], $old, null, null, 'Menghapus pasien: ' . $name);
        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null): array
    {
        return $request->validate([
            'nik' => ['required', 'digits:16', Rule::unique('patients', 'nik')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'category' => ['required', 'in:anak,ibu_hamil,lansia'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'name.required' => 'Nama wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'category.required' => 'Kategori pasien wajib dipilih.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);
    }
}
