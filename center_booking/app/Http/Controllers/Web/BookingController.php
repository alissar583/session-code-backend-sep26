<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Space;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with([
            'customer.user',
            'space.center',
        ])->latest();

        // Filter by booking status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by booking date
        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        // Search by customer, space, or center
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('customer.user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('space', function ($spaceQuery) use ($search) {
                    $spaceQuery->where('name', 'like', "%{$search}%")
                        ->orWhereHas('center', function ($centerQuery) use ($search) {
                            $centerQuery->where('name', 'like', "%{$search}%");
                        });
                });
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load([
            'customer.user',
            'space.center',
        ]);

        return view('bookings.show', compact('booking'));
    }

    public function confirm(Booking $booking)
    {
        try {
            DB::transaction(function () use ($booking) {

                // Lock the space to prevent simultaneous confirmations
                $space = Space::whereKey($booking->space_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $currentBooking = Booking::whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($currentBooking->status !== 'Pending') {
                    throw ValidationException::withMessages([
                        'booking' => 'Only pending bookings can be confirmed.',
                    ]);
                }

                $space->load('center');

                if (!$space->center || $space->center->status !== 'Active') {
                    throw ValidationException::withMessages([
                        'booking' => 'Cannot confirm a booking for an inactive center.',
                    ]);
                }

                if ($space->status !== 'Available') {
                    throw ValidationException::withMessages([
                        'booking' => 'This space is currently under maintenance.',
                    ]);
                }

                if ($currentBooking->number_of_people > $space->maximum_capacity) {
                    throw ValidationException::withMessages([
                        'booking' => 'The number of people exceeds the space capacity.',
                    ]);
                }

                if ($currentBooking->booking_date->lt(today())) {
                    throw ValidationException::withMessages([
                        'booking' => 'Cannot confirm a booking with a past date.',
                    ]);
                }

                if ($currentBooking->end_time <= $currentBooking->start_time) {
                    throw ValidationException::withMessages([
                        'booking' => 'The end time must be later than the start time.',
                    ]);
                }

                // Check for overlapping confirmed bookings
                $hasConflict = Booking::where('space_id', $space->id)
                    ->whereDate('booking_date', $currentBooking->booking_date)
                    ->where('status', 'Confirmed')
                    ->where('start_time', '<', $currentBooking->end_time)
                    ->where('end_time', '>', $currentBooking->start_time)
                    ->exists();

                if ($hasConflict) {
                    throw ValidationException::withMessages([
                        'booking' => 'This space already has a confirmed booking during this time.',
                    ]);
                }

                $currentBooking->update([
                    'status' => 'Confirmed',
                ]);
            });

            return redirect()
                ->route('bookings.show', $booking)
                ->with('success', 'Booking confirmed successfully.');

        } catch (ValidationException $exception) {
            return redirect()
                ->route('bookings.show', $booking)
                ->withErrors($exception->errors());
        }
    }

    
public function reject(Booking $booking)
{
    $updated = Booking::whereKey($booking->id)
        ->where('status', 'Pending')
        ->update(['status' => 'Rejected']);

    if (!$updated) {
        return redirect()
            ->route('bookings.show', $booking)
            ->with('error', 'Only pending bookings can be rejected.');
    }

    return redirect()
        ->route('bookings.show', $booking)
        ->with('success', 'Booking rejected successfully.');
}

}
