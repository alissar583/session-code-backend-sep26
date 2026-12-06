
@extends('layouts.app')

@section('title', 'Space Details | Center Booking')
@section('page-heading', 'Space Details')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
    <div>
        <h1 class="page-title">{{ $space->name }}</h1>
        <p class="page-description">
            View complete information about this space.
        </p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('spaces.edit', $space) }}" class="btn btn-primary">
            Edit Space
        </a>

        <a href="{{ route('spaces.index') }}" class="btn btn-light">
            Back to Spaces
        </a>
    </div>
</div>

<div class="card">

    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">Space Overview</h3>
            <p class="page-description">Space ID: #{{ $space->id }}</p>
        </div>

        @if($space->status === 'Available')
            <span class="btn btn-success">Available</span>
        @else
            <span class="btn btn-danger">Maintenance</span>
        @endif
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <small>Space Name</small>
            <strong>{{ $space->name }}</strong>
        </div>

        <div class="detail-item">
            <small>Center</small>
            <strong>{{ $space->center->name ?? 'N/A' }}</strong>
        </div>

        <div class="detail-item">
            <small>Space Type</small>
            <strong>{{ $space->type }}</strong>
        </div>

        <div class="detail-item">
            <small>Maximum Capacity</small>
            <strong>{{ $space->maximum_capacity }} People</strong>
        </div>

        <div class="detail-item">
            <small>Hourly Price</small>
            <strong>{{ number_format($space->hourly_price, 2) }}</strong>
        </div>

        <div class="detail-item">
            <small>Current Status</small>
            <strong>{{ $space->status }}</strong>
        </div>

        <div class="detail-item" style="grid-column:1 / -1;">
            <small>Description</small>
            <strong>{{ $space->description ?: 'No description provided.' }}</strong>
        </div>

    </div>
</div>

@endsection
