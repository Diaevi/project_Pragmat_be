<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingType extends Model
{
    protected $fillable = [
        'name', 'short_name', 'category', 'legal_basis', 'periodicity_months',
        'notification_category', 'notify_planning_days', 'notify_urgent_days',
        'notify_critical_days', 'description', 'grade_group', 'grade_level'
    ];
    
    public function trainingRecords(): HasMany
    {
        return $this->hasMany(TrainingRecord::class);
    }
    
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'training_records')
                    ->withPivot('status', 'action_status', 'completion_date', 'expiry_date')
                    ->withTimestamps();
    }
    
    public function requiredForPositions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'position_training_requirements');
    }
}