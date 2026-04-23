<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingRecord extends Model
{
    protected $fillable = [
        'employee_id', 'training_type_id', 'status', 'action_status',
        'completion_date', 'expiry_date', 'snoozed_until', 'action_note',
        'certificate_number'
    ];
    
    protected $casts = [
        'completion_date' => 'date',
        'expiry_date' => 'date',
        'snoozed_until' => 'date',
    ];
    
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
    
    public function trainingType(): BelongsTo
    {
        return $this->belongsTo(TrainingType::class);
    }
}