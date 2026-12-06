
@extends('layouts.app')

@section('title', 'Center Details | Center Booking')
@section('page-heading', 'Center Details')

@section('content')

    <div class="page-title">{{ $center->name }}</div>
    <p class="page-description">Center information and its spaces.</p>

    <div class="card">
        <div class="card-header">
            <h3>Center Information</h3>

            <a href="{{ route('centers.edit', $center) }}" class="btn btn-primary">
                Edit Center
            </a>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <small>Name</small>
                <strong>{{ $center->name }}</strong>
            </div>

            <div class="detail-item">
                <small>Status</small>
                <strong>{{ $center->status }}</strong>
            </div>

            <div class="detail-item">
                <small>Address</small>
                <strong>{{ $center->address }}</strong>
            </div>

            <div class="detail-item">
                <small>City</small>
                <strong>{{ $center->city }}</strong>
            </div>

            <div class="detail-item">
                <small>Country</small>
                <strong>{{ $center->country }}</strong>
            </div>

            <div class="detail-item">
                <small>Contact Number</small>
                <strong>{{ $center->contact_number }}</strong>
            </div>

            <div class="detail-item">
                <small>Latitude</small>
                <strong>{{ $center->latitude ?? 'Not provided' }}</strong>
            </div>

            <div class="detail-item">
                <small>Longitude</small>
                <strong>{{ $center->longitude ?? 'Not provided' }}</strong>
            </div>

            <div class="detail-item">
                <small>Description</small>
                <strong>{{ $center->description ?? 'No description' }}</strong>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:22px;">
        <h3>Spaces in this Center</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Hourly Price</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($center->spaces as $space)
                        <tr>
                            <td>{{ $space->name }}</td>
                            <td>{{ $space->type }}</td>
                            <td>{{ $space->maximum_capacity }}</td>
                            <td>{{ $space->hourly_price }}</td>
                            <td>{{ $space->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No spaces have been added to this center yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <a href="{{ route('centers.index') }}" class="btn btn-light">Back to Centers</a>
        </div>
    </div>

@endsection
