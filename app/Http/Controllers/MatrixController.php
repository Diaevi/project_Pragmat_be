<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\TrainingType;
use App\Models\TrainingRecord;
use Illuminate\Http\Request;

class MatrixController extends Controller
{
    public function index(Request $request)
    {
        $positions = Position::with(['department', 'requiredTrainings', 'employees'])->get();
        $trainingTypes = TrainingType::all();
        
        // Формируем требования
        $requirements = [];
        foreach ($positions as $position) {
            foreach ($position->requiredTrainings as $training) {
                $requirements[] = [
                    'position_id' => $position->id,
                    'training_type_id' => $training->id,
                ];
            }
        }
        
        // Формируем статистику по обучениям
        $trainingStats = [];
        foreach ($trainingTypes as $training) {
            $records = TrainingRecord::where('training_type_id', $training->id)->get();
            
            $trainingStats[] = [
                'training_type_id' => $training->id,
                'name' => $training->name,
                'expired_count' => $records->where('status', 'expired')->count(),
                'expiring_count' => $records->where('status', 'expiring_soon')->count(),
                'completed_count' => $records->where('status', 'active')->count(),
                'total_count' => $records->count(),
            ];
        }
        
        return response()->json([
            'positions' => $positions->map(function ($position) {
                return [
                    'id' => $position->id,
                    'name' => $position->name,
                    'department_name' => $position->department->name,
                ];
            }),
            'trainingTypes' => $trainingTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'category' => $type->category,
                    'grade_group' => $type->grade_group,
                    'grade_level' => $type->grade_level,
                ];
            }),
            'requirements' => $requirements,
            'trainingStats' => $trainingStats,
        ]);
    }
}