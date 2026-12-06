
@extends('layouts.app')

@section('title', 'Booking Details | Center Booking')
@section('page-heading', 'Booking Details')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
    <div>
        <h1 class="page-title">Booking #{{ $booking->id }}</h1>
        <p class="page-description">Review booking information and manage its status.</p>
    </div>

    <a href="{{ route('bookings.index') }}" class="btn btn-light">
        Back to Bookings
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card" style="margin-bottom:22px;">
    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">Booking Information</h3>
            <p class="page-description">Reservation details and current status.</p>
        </div>

        @if($booking->status === 'Confirmed')
            <span class="btn btn-success">Confirmed</span>
        @elseif($booking->status === 'Pending')
            <span class="btn btn-light">Pending</span>
        @elseif($booking->status === 'Rejected')
            <span class="btn btn-danger">Rejected</span>
        @else
            <span class="btn btn-light">Cancelled</span>
        @endif
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <small>Booking ID</small>
            <strong>#{{ $booking->id }}</strong>
        </div>

        <div class="detail-item">
            <small>Booking Date</small>
            <strong>{{ $booking->booking_date->format('F d, Y') }}</strong>
        </div>

        <div class="detail-item">
            <small>Start Time</small>
            <strong>{{ substr($booking->start_time, 0, 5) }}</strong>
        </div>

        <div class="detail-item">
            <small>End Time</small>
            <strong>{{ substr($booking->end_time, 0, 5) }}</strong>
        </div>

        <div class="detail-item">
            <small>Number of People</small>
            <strong>{{ $booking->number_of_people }}</strong>
        </div>

        <div class="detail-item">
            <small>Total Price</small>
            <strong>{{ number_format($booking->total_price, 2) }}</strong>
        </div>

        <div class="detail-item">
            <small>Created At</small>
            <strong>{{ $booking->created_at->format('M d, Y - h:i A') }}</strong>
        </div>

    </div>
</div>

<div class="card" style="margin-bottom:22px;">
    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">Customer Information</h3>
            <p class="page-description">Details of the customer who made this booking.</p>
        </div>
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <small>Customer Name</small>
            <strong>{{ $booking->customer->user->name ?? 'N/A' }}</strong>
        </div>

        <div class="detail-item">
            <small>Email Address</small>
            <strong>{{ $booking->customer->user->email ?? 'N/A' }}</strong>
        </div>

        <div class="detail-item">
            <small>Phone Number</small>
            <strong>{{ $booking->customer->user->phone_number ?? 'Not provided' }}</strong>
        </div>

    </div>
</div>

<div class="card" style="margin-bottom:22px;">
    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">Space Information</h3>
            <p class="page-description">The reserved space and its center.</p>
        </div>
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <small>Space Name</small>
            <strong>{{ $booking->space->name ?? 'N/A' }}</strong>
        </div>

        <div class="detail-item">
            <small>Center Name</small>
            <strong>{{ $booking->space->center->name ?? 'N/A' }}</strong>
        </div>

        <div class="detail-item">
            <small>Space Type</small>
            <strong>{{ $booking->space->type ?? 'N/A' }}</strong>
        </div>

        <div class="detail-item">
            <small>Maximum Capacity</small>
            <strong>{{ $booking->space->maximum_capacity ?? 'N/A' }}</strong>
        </div>

    </div>
</div>

@if($booking->status === 'Pending')
    <div class="card">
        <div class="card-header">
            <div>
                <h3 style="margin:0 0 7px;">Booking Actions</h3>
                <p class="page-description">Accept or reject this pending booking.</p>
            </div>
        </div>

        <div class="form-actions">

            <form action="{{ route('bookings.confirm', $booking) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to confirm this booking?')">
                @csrf

                <button type="submit" class="btn btn-success">
                    Confirm Booking
                </button>
            </form>

            <form action="{{ route('bookings.reject', $booking) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to reject this booking?')">
                @csrf

                <button type="submit" class="btn btn-danger">
                    Reject Booking
                </button>
            </form>

        </div>
    </div>
@else
    <div class="card">
        <h3 style="margin-top:0;">Booking Actions</h3>
        <p class="page-description">
            This booking has already been {{ strtolower($booking->status) }}.
            No further action is available.
        </p>
    </div>
@endif

@endsection
