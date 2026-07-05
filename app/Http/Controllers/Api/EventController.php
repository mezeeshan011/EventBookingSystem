<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date')->get()->map(function ($event) {
            $event->status = Carbon::parse($event->event_date)->isPast() ? 'Expired' : 'Active';
            return $event;
        });

        return response()->json($events);
    }

    public function show(Event $event)
    {
        $event->status = Carbon::parse($event->event_date)->isPast() ? 'Expired' : 'Active';

        return response()->json($event);
    }
}
