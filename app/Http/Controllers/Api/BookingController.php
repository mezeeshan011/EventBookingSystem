<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request)
    {
        $validated = $request->validated();

        try {
            $booking = DB::transaction(function () use ($validated, $request) {
                $event = Event::lockForUpdate()->findOrFail($validated['event_id']);

                if (Carbon::parse($event->event_date)->isPast()) {
                    throw new \Exception('This event has already expired.');
                }

                if ($validated['seats_booked'] > $event->available_seats) {
                    throw new \Exception('Not enough available seats for this event.');
                }

                $event->decrement('available_seats', $validated['seats_booked']);

                return Booking::create([
                    'user_id' => $request->user()->id,
                    'event_id' => $event->id,
                    'seats_booked' => $validated['seats_booked'],
                    'booking_date' => now(),
                ]);
            });

            return response()->json($booking, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function myBookings(Request $request)
    {
        $bookings = $request->user()->bookings()->with('event')->get();

        return response()->json($bookings);
    }
}
