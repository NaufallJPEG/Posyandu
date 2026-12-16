<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['user_id','patient_id','action','entity_type','entity_id','old_data','new_data','description'];
    protected $casts = ['old_data' => 'array', 'new_data' => 'array'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function patient(): BelongsTo { return $this->belongsTo(Patient::class); }

    public static function record(string $action, ?string $entityType = null, $entityId = null, $old = null, $new = null, ?int $patientId = null, ?string $description = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'patient_id' => $patientId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_data' => $old,
            'new_data' => $new,
            'description' => $description,
        ]);
    }
}
