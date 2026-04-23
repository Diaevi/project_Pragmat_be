<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrainingType;
use Illuminate\Http\Request;

class TrainingTypesController extends Controller
{
    public function index(Request $request)
    {
        $trainingTypes = TrainingType::all();
        
        return response()->json($trainingTypes);
    }
}