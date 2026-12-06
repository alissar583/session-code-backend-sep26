
@extends('layouts.app')

@section('title', 'Dashboard | Center Booking')
@section('page-heading', 'Dashboard')

@section('content')

<div class="dashboard-welcome">
    <div>
        <h1 class="page-title">
            Welcome back, {{ auth()->user()->name }}!
        </h1>
        <p class="page-description">
            Here's your Center Booking management workspace.
        </p>
    </div>

    <span class="btn btn-success">System Active</span>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-label">Total Bookings</div>
        <div class="stat-value">{{ $stats['total_bookings'] }}</div>
        <div class="stat-note">All reservation records</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Pending Bookings</div>
        <div class="stat-value">{{ $stats['pending_bookings'] }}</div>
        <div class="stat-note">Waiting for approval</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Confirmed Bookings</div>
        <div class="stat-value">{{ $stats['confirmed_bookings'] }}</div>
        <div class="stat-note">Approved reservations</div>
    </div>

<div class="stat-card">
    <div class="stat-label">Rejected Bookings</div>
    <div class="stat-value">{{ $stats['rejected_bookings'] }}</div>
    <div class="stat-note">Rejected reservations</div>
</div>

    <div class="stat-card">
        <div class="stat-label">Cancelled Bookings</div>
        <div class="stat-value">{{ $stats['cancelled_bookings'] }}</div>
        <div class="stat-note">Cancelled reservations</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Centers</div>
        <div class="stat-value">{{ $stats['total_centers'] }}</div>
        <div class="stat-note">{{ $stats['active_centers'] }} active centers</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Spaces</div>
        <div class="stat-value">{{ $stats['total_spaces'] }}</div>
        <div class="stat-note">{{ $stats['available_spaces'] }} available spaces</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Customers</div>
        <div class="stat-value">{{ $stats['total_customers'] }}</div>
        <div class="stat-note">Registered customers</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Employees</div>
        <div class="stat-value">{{ $stats['total_employees'] }}</div>
        <div class="stat-note">System employees</div>
    </div>

</div>

<div class="card" style="margin-top:25px;">

    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">Recent Bookings</h3>
            <p class="page-description">
                The latest customer reservations.
            </p>
        </div>

        <a href="{{ route('bookings.index') }}" class="btn btn-primary">
            View All Bookings
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Space</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentBookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>

                        <td>
                            {{ $booking->customer->user->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $booking->space->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $booking->booking_date->format('M d, Y') }}
                        </td>

                        <td>
                            @if($booking->status === 'Confirmed')
                                <span class="btn btn-success">Confirmed</span>
                            @elseif($booking->status === 'Pending')
                                <span class="btn btn-light">Pending</span>
                            @elseif($booking->status === 'Rejected')
                                <span class="btn btn-danger">Rejected</span>
                            @else
                                <span class="btn btn-light">Cancelled</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('bookings.show', $booking) }}"
                               class="action-link">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px;">
                            No bookings available yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<div class="card" style="margin-top:22px;">

    <h3 style="margin-top:0;">Account Overview</h3>

    <div class="detail-grid">

        <div class="detail-item">
            <small>Full Name</small>
            <strong>{{ auth()->user()->name }}</strong>
        </div>

        <div class="detail-item">
            <small>Email Address</small>
            <strong>{{ auth()->user()->email }}</strong>
        </div>

        <div class="detail-item">
            <small>Account Type</small>
            <strong>{{ str_replace('_', ' ', ucfirst(auth()->user()->type)) }}</strong>
        </div>

        <div class="detail-item">
            <small>Phone Number</small>
            <strong>{{ auth()->user()->phone_number ?: 'Not provided' }}</strong>
        </div>

    </div>

</div>

@if(auth()->user()->type === 'super_admin')

<div class="card" style="margin-top:22px;">
    <h3 style="margin-top:0;">Quick Access</h3>

    <div class="actions">

        @if(auth()->user()->type === 'super_admin')
            <a href="{{ route('employees.index') }}" class="btn btn-primary">
                Manage Employees
            </a>
        @endif

        <a href="{{ route('centers.index') }}" class="btn btn-light">
            Manage Centers
        </a>

        <a href="{{ route('spaces.index') }}" class="btn btn-light">
            Manage Spaces
        </a>

    </div>
</div>

@endif

@endsection
