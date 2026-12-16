<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Immunization extends Model
{
    protected $fillable = ['patient_id','vaccine_name','dose_number','administration_date','officer_id','status','next_schedule_date','notes'];
    protected $casts = ['administration_date' => 'date', 'next_schedule_date' => 'date'];

    public function patient(): BelongsTo { return $this->belongsTo(Patient::class); }
    public function officer(): BelongsTo { return $this->belongsTo(User::class, 'officer_id'); }

    public function statusLabel(): string
    {
        return match($this->status) {
            'diberikan' => 'Diberikan',
            'terjadwal' => 'Terjadwal',
            'tertunda' => 'Tertunda',
            default => ucfirst($this->status),
        };
    }
}
