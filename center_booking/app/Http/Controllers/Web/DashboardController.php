<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Space;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'Pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'Confirmed')->count(),
            'rejected_bookings' => Booking::where('status', 'Rejected')->count(),
            'cancelled_bookings' => Booking::where('status', 'Cancelled')->count(),
            'total_centers' => Center::count(),
            'active_centers' => Center::where('status', 'Active')->count(),
            'total_spaces' => Space::count(),
            'available_spaces' => Space::where('status', 'Available')->count(),
            'total_customers' => Customer::count(),
            'total_employees' => Employee::count(),
        ];

        $recentBookings = Booking::with([
            'customer.user',
            'space.center',
        ])->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentBookings'));
    }
}
