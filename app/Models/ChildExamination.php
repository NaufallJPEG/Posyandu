<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildExamination extends Model
{
    protected $fillable = ['patient_id','examination_date','height','weight','head_circumference','notes','recorded_by'];
    protected $casts = ['examination_date' => 'date'];

    public function patient(): BelongsTo { return $this->belongsTo(Patient::class); }
    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
