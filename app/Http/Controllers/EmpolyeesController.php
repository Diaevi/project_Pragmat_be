<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\TrainingRecord;
use Illuminate\Http\Request;

class EmployeesController extends Controller
{
    public function index(Request $request)
    {
        $compact = $request->boolean('compact', false);
        
        $query = Employee::with(['position.department']);
        
        if ($compact) {
            $employees = $query->get();
            return response()->json($employees->map(function ($employee) {
                $records = $employee->trainingRecords;
                $total = $records->count();
                $active = $records->where('status', 'active')->count();
                $compliancePercent = $total > 0 ? round(($active / $total) * 100) : 0;
                
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'tab_number' => $employee->tab_number,
                    'status' => $employee->status,
                    'position_name' => $employee->position->name,
                    'department_name' => $employee->position->department->name,
                    'compliance_percent' => $compliancePercent,
                    'expired_count' => $records->where('status', 'expired')->count(),
                    'expiring_count' => $records->where('status', 'expiring_soon')->count(),
                ];
            }));
        }
        
        // Полная версия для настроек
        return response()->json($query->get()->map(function ($employee) {
            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'tab_number' => $employee->tab_number,
                'status' => $employee->status,
                'position_name' => $employee->position->name,
                'position_id' => $employee->position_id,
                'department_name' => $employee->position->department->name,
                'department_id' => $employee->position->department_id,
            ];
        }));
    }
    
    public function show($id)
    {
        $employee = Employee::with(['position.department', 'trainingRecords.trainingType'])->findOrFail($id);
        
        return response()->json([
            'id' => $employee->id,
            'name' => $employee->name,
            'tab_number' => $employee->tab_number,
            'status' => $employee->status,
            'position' => [
                'id' => $employee->position->id,
                'name' => $employee->position->name,
                'department' => $employee->position->department->name,
            ],
            'trainings' => $employee->trainingRecords->map(function ($record) {
                return [
                    'id' => $record->id,
                    'training_type_id' => $record->training_type_id,
                    'training_name' => $record->trainingType->name,
                    'status' => $record->status,
                    'completion_date' => $record->completion_date?->format('Y-m-d'),
                    'expiry_date' => $record->expiry_date?->format('Y-m-d'),
                ];
            }),
        ]);
    }
}