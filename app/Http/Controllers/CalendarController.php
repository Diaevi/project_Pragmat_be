<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\CalendarJournal;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $events = CalendarEvent::orderBy('event_date', 'desc')->get();
        $journals = CalendarJournal::all();
        
        $months = [];
        foreach ($events->groupBy(function ($event) {
            return $event->event_date->format('Y-m');
        }) as $monthKey => $monthEvents) {
            $date = \Carbon\Carbon::createFromFormat('Y-m', $monthKey);
            $months[] = [
                'month' => $monthKey,
                'label' => $date->translatedFormat('F Y'),
                'events' => $monthEvents->map(function ($event) {
                    return [
                        'id' => $event->id,
                        'title' => $event->title,
                        'trainingTypeId' => $event->training_type_id,
                        'trainingTypeName' => $event->training_type_name,
                        'trainingCategory' => $event->training_category,
                        'eventDate' => $event->event_date->format('Y-m-d'),
                        'endDate' => $event->end_date?->format('Y-m-d'),
                        'eventType' => $event->event_type,
                        'location' => $event->location,
                        'provider' => $event->provider,
                        'status' => $event->status,
                        'notes' => $event->notes,
                        'cost' => $event->cost,
                        'createdAt' => $event->created_at,
                        'isRecurring' => $event->is_recurring,
                        'monthKey' => $event->event_date->format('Y-m'),
                        'participantCount' => $event->participant_count,
                    ];
                }),
                'totalEvents' => $monthEvents->count(),
            ];
        }
        
        return response()->json([
            'months' => $months,
            'journals' => $journals,
        ]);
    }
}