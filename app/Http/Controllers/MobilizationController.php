<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mobilization;
use Illuminate\Http\Request;

class MobilizationController extends Controller
{
    public function index(Request $request)
    {
        $mobilizations = Mobilization::all();
        
        return response()->json($mobilizations->map(function ($mobilization) {
            $hasIssues = $mobilization->assigned_count < $mobilization->total_positions;
            
            return [
                'id' => $mobilization->id,
                'name' => $mobilization->name,
                'client' => $mobilization->client,
                'location' => $mobilization->location,
                'start_date' => $mobilization->start_date->format('Y-m-d'),
                'end_date' => $mobilization->end_date->format('Y-m-d'),
                'status' => $mobilization->status,
                'notes' => $mobilization->notes,
                'created_at' => $mobilization->created_at,
                'updated_at' => $mobilization->updated_at,
                'totalPositions' => $mobilization->total_positions,
                'assignedCount' => $mobilization->assigned_count,
                'hasIssues' => $hasIssues,
                'issueCount' => $hasIssues ? $mobilization->total_positions - $mobilization->assigned_count : 0,
            ];
        }));
    }
}