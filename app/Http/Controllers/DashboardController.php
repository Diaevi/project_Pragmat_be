<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\TrainingRecord;
use App\Models\TrainingType;
use App\Services\ComplianceService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $complianceService;
    
    public function __construct(ComplianceService $complianceService)
    {
        $this->complianceService = $complianceService;
    }
    
    public function index(Request $request)
    {
        $totalEmployees = Employee::count();
        
        $activeTrainings = TrainingRecord::where('status', 'active')->count();
        
        $expiringSoon = TrainingRecord::where('status', 'expiring_soon')->count();
        
        $expired = TrainingRecord::where('status', 'expired')->count();
        
        $required = TrainingRecord::where('status', 'required')->count();
        
        $totalRequired = $activeTrainings + $expiringSoon + $expired + $required;
        $compliancePercent = $totalRequired > 0 ? round(($activeTrainings / $totalRequired) * 100) : 0;
        
        $departmentStats = $this->getDepartmentStats();
        
        $urgentItems = $this->getUrgentItems();
        
        return response()->json([
            'totalEmployees' => $totalEmployees,
            'activeTrainings' => $activeTrainings,
            'expiringSoon' => $expiringSoon,
            'expired' => $expired,
            'required' => $required,
            'compliancePercent' => $compliancePercent,
            'complianceGrade' => $this->getComplianceGrade($compliancePercent),
            'departmentStats' => $departmentStats,
            'urgentItems' => $urgentItems,
        ]);
    }
    
    private function getDepartmentStats(): array
    {
        $departments = \App\Models\Department::with('employees')->get();
        $stats = [];
        
        foreach ($departments as $department) {
            $active = 0;
            $expiring = 0;
            $expired = 0;
            $required = 0;
            $total = 0;
            
            foreach ($department->employees as $employee) {
                $records = $employee->trainingRecords;
                foreach ($records as $record) {
                    $total++;
                    switch ($record->status) {
                        case 'active': $active++; break;
                        case 'expiring_soon': $expiring++; break;
                        case 'expired': $expired++; break;
                        case 'required': $required++; break;
                    }
                }
            }
            
            $stats[] = [
                'department' => $department->name,
                'active' => $active,
                'expiring' => $expiring,
                'expired' => $expired,
                'required' => $required,
                'total' => $total,
            ];
        }
        
        return $stats;
    }
    
    private function getUrgentItems(): array
    {
        $records = TrainingRecord::whereIn('status', ['expired', 'expiring_soon'])
            ->with(['employee', 'trainingType'])
            ->orderBy('expiry_date')
            ->limit(30)
            ->get();
        
        $items = [];
        foreach ($records as $record) {
            $daysLeft = $record->expiry_date ? now()->diffInDays($record->expiry_date, false) : 0;
            
            $items[] = [
                'employeeId' => $record->employee_id,
                'employeeName' => $record->employee->name,
                'trainingName' => $record->trainingType->name,
                'legalBasis' => $record->trainingType->legal_basis,
                'notificationCategory' => $record->trainingType->notification_category,
                'expiryDate' => $record->expiry_date?->format('Y-m-d'),
                'status' => $record->status,
                'daysLeft' => $daysLeft,
                'planningDays' => $record->trainingType->notify_planning_days,
                'urgentDays' => $record->trainingType->notify_urgent_days,
                'criticalDays' => $record->trainingType->notify_critical_days,
                'alertLevel' => $record->status,
            ];
        }
        
        return $items;
    }
    
    private function getComplianceGrade(float $percent): string
    {
        if ($percent >= 90) return 'A';
        if ($percent >= 80) return 'B';
        if ($percent >= 70) return 'C';
        if ($percent >= 60) return 'D';
        return 'F';
    }
}