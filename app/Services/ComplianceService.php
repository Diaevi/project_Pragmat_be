<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\TrainingRecord;
use App\Models\TrainingType;
use Carbon\Carbon;

class ComplianceService
{
    public function calculateEmployeeCompliance(Employee $employee): array
    {
        $requiredTrainings = $employee->position->requiredTrainings;
        $completedTrainings = $employee->trainingRecords;
        
        $total = $requiredTrainings->count();
        $valid = 0;
        $expiring = 0;
        $expired = 0;
        $missing = 0;
        
        foreach ($requiredTrainings as $required) {
            $record = $completedTrainings->firstWhere('training_type_id', $required->id);
            
            if (!$record) {
                $missing++;
            } elseif ($record->status === 'active') {
                $valid++;
            } elseif ($record->status === 'expiring_soon') {
                $expiring++;
            } elseif ($record->status === 'expired') {
                $expired++;
            }
        }
        
        $percent = $total > 0 ? round(($valid / $total) * 100) : 0;
        
        return [
            'total' => $total,
            'valid' => $valid,
            'expiring' => $expiring,
            'expired' => $expired,
            'missing' => $missing,
            'percent' => $percent,
        ];
    }
    
    public function updateTrainingStatus(TrainingRecord $record): void
    {
        $trainingType = $record->trainingType;
        
        if (!$record->expiry_date) {
            $record->status = 'active';
            $record->save();
            return;
        }
        
        $daysLeft = Carbon::now()->diffInDays($record->expiry_date, false);
        
        if ($daysLeft < 0) {
            $record->status = 'expired';
        } elseif ($daysLeft <= $trainingType->notify_urgent_days) {
            $record->status = 'expiring_soon';
        } else {
            $record->status = 'active';
        }
        
        $record->save();
    }
}