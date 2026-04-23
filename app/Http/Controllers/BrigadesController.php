<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brigade;
use App\Models\TrainingRecord;
use Illuminate\Http\Request;

class BrigadesController extends Controller
{
    public function index(Request $request)
    {
        $brigades = Brigade::with(['members', 'rotations'])->get();
        
        return response()->json($brigades->map(function ($brigade) {
            $memberCount = $brigade->members->count();
            $compliance = $this->calculateCompliance($brigade->members);
            
            $rotations = $brigade->rotations->map(function ($rotation) use ($compliance) {
                return [
                    'id' => $rotation->id,
                    'name' => $rotation->name,
                    'startDate' => $rotation->start_date->format('Y-m-d'),
                    'endDate' => $rotation->end_date->format('Y-m-d'),
                    'status' => $rotation->status,
                    'compliancePercent' => $compliance['percent'],
                    'complianceValid' => $compliance['valid'],
                    'complianceTotal' => $compliance['total'],
                ];
            });
            
            $nextRotation = $brigade->rotations
                ->where('status', 'scheduled')
                ->sortBy('start_date')
                ->first();
            
            return [
                'id' => $brigade->id,
                'name' => $brigade->name,
                'description' => $brigade->description,
                'created_at' => $brigade->created_at,
                'memberCount' => $memberCount,
                'compliance' => $compliance,
                'rotations' => $rotations,
                'nextRotation' => $nextRotation ? [
                    'name' => $nextRotation->name,
                    'startDate' => $nextRotation->start_date->format('Y-m-d'),
                ] : null,
            ];
        }));
    }
    
    private function calculateCompliance($members): array
    {
        $total = 0;
        $valid = 0;
        $expiring = 0;
        $expired = 0;
        
        foreach ($members as $member) {
            $records = $member->trainingRecords;
            foreach ($records as $record) {
                $total++;
                switch ($record->status) {
                    case 'active': $valid++; break;
                    case 'expiring_soon': $expiring++; break;
                    case 'expired': $expired++; break;
                }
            }
        }
        
        $percent = $total > 0 ? round(($valid / $total) * 100) : 0;
        
        return [
            'total' => $total,
            'valid' => $valid,
            'expiring' => $expiring,
            'expired' => $expired,
            'percent' => $percent,
        ];
    }
}