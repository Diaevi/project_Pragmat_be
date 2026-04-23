<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\TrainingType;
use App\Models\TrainingRecord;
use Illuminate\Http\Request;

class HeatmapController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::with(['position.department'])->get();
        $trainingTypes = TrainingType::all();
        
        $cells = TrainingRecord::all()->map(function ($record) {
            return [
                'employeeId' => $record->employee_id,
                'trainingTypeId' => $record->training_type_id,
                'status' => $record->status,
                'completionDate' => $record->completion_date?->format('Y-m-d'),
                'expiryDate' => $record->expiry_date?->format('Y-m-d'),
            ];
        });
        
        return response()->json([
            'employees' => $employees->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'department' => $employee->position->department->name,
                    'position' => $employee->position->name,
                ];
            }),
            'trainingTypes' => $trainingTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'category' => $type->category,
                ];
            }),
            'cells' => $cells,
        ]);
    }
}