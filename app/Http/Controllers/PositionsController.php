<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionsController extends Controller
{
    public function index(Request $request)
    {
        $positions = Position::with(['department', 'employees'])->get();
        
        return response()->json($positions->map(function ($position) {
            return [
                'id' => $position->id,
                'name' => $position->name,
                'department_id' => $position->department_id,
                'department_name' => $position->department->name,
                'employee_count' => $position->employees->count(),
            ];
        }));
    }
}