<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentsController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::all();
        
        return response()->json($departments->map(function ($department) {
            return [
                'id' => $department->id,
                'name' => $department->name,
            ];
        }));
    }
}