<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Space;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function availableSpaces(Request $request)
    {
        $validated = $request->validate([
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'number_of_people' => ['required', 'integer', 'min:1'],
        ]);

        if (Carbon::parse($validated['booking_date'].' '.$validated['start_time'])->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => 'The booking start time must be in the future.',
            ]);
        }

        $validated['start_time'] .= ':00';
        $validated['end_time'] .= ':00';

        $spaces = Space::with('center')
            ->where('status', 'Available')
            ->where('maximum_capacity', '>=', $validated['number_of_people'])
            ->whereHas('center', function ($query) {
                $query->where('status', 'Active');
            })
            ->whereDoesntHave('bookings', function ($query) use ($validated) {
                $query->whereDate('booking_date', $validated['booking_date'])
                    ->where('status', 'Confirmed')
                    ->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })
            ->get();

        return response()->json([
            'message' => 'Available spaces retrieved successfully.',
            'spaces' => $spaces,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'space_id' => ['required', 'integer', 'exists:spaces,id'],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'number_of_people' => ['required', 'integer', 'min:1'],
        ]);

        $bookingDateTime = Carbon::parse(
            $validated['booking_date'].' '.$validated['start_time']
        );

        if ($bookingDateTime->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => 'The booking start time must be in the future.',
            ]);
        }

        $validated['start_time'] .= ':00';
        $validated['end_time'] .= ':00';

        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $booking = DB::transaction(function () use ($validated, $customer) {

            $space = Space::whereKey($validated['space_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $space->load('center');

            if (!$space->center || $space->center->status !== 'Active') {
                throw ValidationException::withMessages([
                    'space_id' => 'This center is not active.',
                ]);
            }

            if ($space->status !== 'Available') {
                throw ValidationException::withMessages([
                    'space_id' => 'This space is under maintenance.',
                ]);
            }

            if ($validated['number_of_people'] > $space->maximum_capacity) {
                throw ValidationException::withMessages([
                    'number_of_people' => 'The number of people exceeds the space capacity.',
                ]);
            }

            $hasConflict = Booking::where('space_id', $space->id)
                ->whereDate('booking_date', $validated['booking_date'])
                ->where('status', 'Confirmed')
                ->where('start_time', '<', $validated['end_time'])
                ->where('end_time', '>', $validated['start_time'])
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'booking_date' => 'This space is already booked during this time.',
                ]);
            }

            $start = Carbon::createFromFormat('!H:i:s', $validated['start_time']);
            $end = Carbon::createFromFormat('!H:i:s', $validated['end_time']);

            $hours = $start->diffInMinutes($end) / 60;

            $totalPrice = round($hours * $space->hourly_price, 2);

            return Booking::create([
                'customer_id' => $customer->id,
                'space_id' => $space->id,
                'booking_date' => $validated['booking_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'number_of_people' => $validated['number_of_people'],
                'total_price' => $totalPrice,
                'status' => 'Pending',
            ]);
        });

        $booking->load('space.center');

        return response()->json([
            'message' => 'Booking created successfully and is pending approval.',
            'booking' => $booking,
        ], 201);
    }

    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $bookings = Booking::with('space.center')
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Customer bookings retrieved successfully.',
            'bookings' => $bookings,
        ]);
    }

    public function show(Request $request, Booking $booking)
    {
        $customer = $request->user()->customer;

        if (!$customer || $booking->customer_id !== $customer->id) {
            return response()->json([
                'message' => 'Booking not found.',
            ], 404);
        }

        $booking->load('space.center');

        return response()->json([
            'message' => 'Booking details retrieved successfully.',
            'booking' => $booking,
        ]);
    }

    public function cancel(Request $request, Booking $booking)
    {
        $customer = $request->user()->customer;

        if (!$customer || $booking->customer_id !== $customer->id) {
            return response()->json([
                'message' => 'Booking not found.',
            ], 404);
        }

        $updated = Booking::whereKey($booking->id)
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->update(['status' => 'Cancelled']);

        if (!$updated) {
            return response()->json([
                'message' => 'Only pending or confirmed bookings can be cancelled.',
            ], 422);
        }

        $booking->refresh();

        return response()->json([
            'message' => 'Booking cancelled successfully.',
            'booking' => $booking,
        ]);
    }
}
