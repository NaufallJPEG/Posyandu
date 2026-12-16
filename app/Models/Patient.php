<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Patient extends Model
{
    protected $fillable = ['nik','name','gender','birth_date','address','phone','category','photo'];

    protected $casts = ['birth_date' => 'date'];

    public function childExaminations(): HasMany { return $this->hasMany(ChildExamination::class)->orderByDesc('examination_date'); }
    public function pregnancyExaminations(): HasMany { return $this->hasMany(PregnancyExamination::class)->orderByDesc('examination_date'); }
    public function elderlyExaminations(): HasMany { return $this->hasMany(ElderlyExamination::class)->orderByDesc('examination_date'); }
    public function immunizations(): HasMany { return $this->hasMany(Immunization::class)->orderByDesc('administration_date'); }
    public function medicalHistories(): HasMany { return $this->hasMany(MedicalHistory::class)->orderByDesc('recorded_date'); }
    public function activityLogs(): HasMany { return $this->hasMany(ActivityLog::class)->latest(); }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? (int) $this->birth_date->diffInYears(Carbon::today()) : null;
    }

    public function getAgeLabelAttribute(): string
    {
        if (!$this->birth_date) return '-';
        $now = Carbon::today();
        $years = (int) $this->birth_date->diffInYears($now);
        $months = (int) $this->birth_date->copy()->addYears($years)->diffInMonths($now);
        if ($years < 5) {
            $totalMonths = (int) $this->birth_date->diffInMonths($now);
            return $years . ' thn ' . $months . ' bln (' . $totalMonths . ' bln)';
        }
        return $years . ' tahun';
    }

    public function categoryLabel(): string
    {
        return match($this->category) {
            'anak' => 'Anak/Balita',
            'ibu_hamil' => 'Ibu Hamil',
            'lansia' => 'Lansia',
            default => '-',
        };
    }

    public function genderLabel(): string
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}
