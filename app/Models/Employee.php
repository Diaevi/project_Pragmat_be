<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = ['name', 'tab_number', 'status', 'position_id'];
    
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
    
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    
    public function trainingRecords(): HasMany
    {
        return $this->hasMany(TrainingRecord::class);
    }
    
    public function trainings(): BelongsToMany
    {
        return $this->belongsToMany(TrainingType::class, 'training_records')
                    ->withPivot('status', 'action_status', 'completion_date', 'expiry_date')
                    ->withTimestamps();
    }
    
    public function brigades(): BelongsToMany
    {
        return $this->belongsToMany(Brigade::class, 'brigade_members');
    }
}