<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PregnancyExamination extends Model
{
    protected $fillable = ['patient_id','examination_date','gestational_age','weight','blood_pressure','hpht','estimated_delivery_date','next_visit_date','notes','recorded_by'];
    protected $casts = [
        'examination_date' => 'date',
        'hpht' => 'date',
        'estimated_delivery_date' => 'date',
        'next_visit_date' => 'date',
    ];

    public function patient(): BelongsTo { return $this->belongsTo(Patient::class); }
    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
