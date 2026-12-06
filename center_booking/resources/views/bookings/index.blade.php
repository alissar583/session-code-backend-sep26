
@extends('layouts.app')

@section('title', 'Bookings | Center Booking')
@section('page-heading', 'Bookings Management')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
    <div>
        <h1 class="page-title">Bookings Management</h1>
        <p class="page-description">Review, track and manage customer bookings.</p>
    </div>

    <span class="btn btn-light">
        {{ $bookings->total() }} Total Bookings
    </span>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="card" style="margin-bottom:22px;">
    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">Filter Bookings</h3>
            <p class="page-description">Search and filter booking records.</p>
        </div>
    </div>

    <form action="{{ route('bookings.index') }}" method="GET">
        <div class="form-grid">

            <div class="form-group">
                <label>Search</label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Customer, email, space or center..."
                >
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="">All Statuses</option>
                    @foreach(['Pending', 'Confirmed', 'Rejected', 'Cancelled'] as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Booking Date</label>
                <input type="date" name="date" value="{{ request('date') }}">
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Apply Filters</button>
            <a href="{{ route('bookings.index') }}" class="btn btn-light">Clear Filters</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">All Bookings</h3>
            <p class="page-description">Customer reservation records.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Space</th>
                    <th>Center</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>People</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>

                        <td>
                            <strong>{{ $booking->customer->user->name ?? 'N/A' }}</strong>
                            <br>
                            <small>{{ $booking->customer->user->email ?? '' }}</small>
                        </td>

                        <td>{{ $booking->space->name ?? 'N/A' }}</td>

                        <td>{{ $booking->space->center->name ?? 'N/A' }}</td>

                        <td>{{ $booking->booking_date->format('M d, Y') }}</td>

                        <td>
                            {{ substr($booking->start_time, 0, 5) }}
                            -
                            {{ substr($booking->end_time, 0, 5) }}
                        </td>

                        <td>{{ $booking->number_of_people }}</td>

                        <td>{{ number_format($booking->total_price, 2) }}</td>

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
                            <a href="{{ route('bookings.show', $booking) }}" class="action-link">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center; padding:35px;">
                            No bookings found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $bookings->links() }}
</div>
@endsection
