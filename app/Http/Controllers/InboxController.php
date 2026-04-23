<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrainingRecord;
use App\Models\TrainingType;
use Illuminate\Http\Request;

class InboxController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'incoming');
        $countOnly = $request->boolean('count_only', false);
        
        $query = TrainingRecord::with(['employee', 'trainingType']);
        
        if ($tab === 'incoming') {
            $query->whereIn('status', ['expired', 'expiring_soon']);
        }
        
        if ($countOnly) {
            return $this->getCounts($tab);
        }
        
        $items = $query->orderBy('expiry_date')->paginate(25);
        
        return response()->json([
            'items' => $this->formatItems($items->items()),
            'counts' => $this->getCounts($tab),
            'departments' => $this->getDepartments(),
            'categories' => $this->getCategories(),
            'birdView' => $this->getBirdView(),
        ]);
    }
    
    private function getCounts(string $tab): array
    {
        return [
            'incoming' => TrainingRecord::whereIn('status', ['expired', 'expiring_soon'])->count(),
            'scheduled' => 0,
            'snoozed' => TrainingRecord::whereNotNull('snoozed_until')->where('snoozed_until', '>', now())->count(),
        ];
    }
    
    private function formatItems(array $items): array
    {
        $result = [];
        foreach ($items as $record) {
            $daysLeft = $record->expiry_date ? now()->diffInDays($record->expiry_date, false) : 0;
            
            $result[] = [
                'id' => $record->id,
                'employeeId' => $record->employee_id,
                'employeeName' => $record->employee->name,
                'trainingTypeId' => $record->training_type_id,
                'trainingName' => $record->trainingType->name,
                'trainingCategory' => $record->trainingType->category,
                'legalBasis' => $record->trainingType->legal_basis,
                'periodicityMonths' => $record->trainingType->periodicity_months,
                'status' => $record->status,
                'actionStatus' => $record->action_status,
                'snoozedUntil' => $record->snoozed_until?->format('Y-m-d'),
                'actionNote' => $record->action_note,
                'expiryDate' => $record->expiry_date?->format('Y-m-d'),
                'completionDate' => $record->completion_date?->format('Y-m-d'),
                'certificateNumber' => $record->certificate_number,
                'departmentName' => $record->employee->position->department->name,
                'daysLeft' => $daysLeft,
                'urgencyLevel' => $this->getUrgencyLevel($daysLeft, $record->trainingType),
            ];
        }
        
        return $result;
    }
    
    private function getUrgencyLevel(int $daysLeft, TrainingType $trainingType): string
    {
        $critical = $trainingType->notify_critical_days;
        if ($daysLeft <= $critical) return 'critical';
        
        if ($daysLeft <= $trainingType->notify_urgent_days) return 'urgent';
        
        return 'planning';
    }
    
    private function getDepartments(): array
    {
        return \App\Models\Department::pluck('name')->toArray();
    }
    
    private function getCategories(): array
    {
        return TrainingType::distinct()->pluck('category')->toArray();
    }
    
    private function getBirdView(): array
    {
        $expired = TrainingRecord::where('status', 'expired')->get();
        $next30 = TrainingRecord::where('status', 'expiring_soon')
            ->whereHas('expiry_date', function ($q) {
                $q->whereBetween('expiry_date', [now(), now()->addDays(30)]);
            })->get();
        $next60 = TrainingRecord::where('status', 'expiring_soon')
            ->whereHas('expiry_date', function ($q) {
                $q->whereBetween('expiry_date', [now()->addDays(31), now()->addDays(60)]);
            })->get();
        
        return [
            'expired' => [
                'count' => $expired->count(),
                'employeeCount' => $expired->pluck('employee_id')->unique()->count(),
                'topTrainings' => $this->getTopTrainings($expired),
            ],
            'next30' => [
                'count' => $next30->count(),
                'topTrainings' => $this->getTopTrainings($next30),
            ],
            'next60' => [
                'count' => $next60->count(),
                'topTrainings' => $this->getTopTrainings($next60),
            ],
        ];
    }
    
    private function getTopTrainings($records): array
    {
        return $records->groupBy('training_type_id')
            ->map(function ($group) {
                return [
                    'name' => $group->first()->trainingType->name,
                    'count' => $group->count(),
                ];
            })
            ->sortByDesc('count')
            ->take(3)
            ->values()
            ->toArray();
    }
}