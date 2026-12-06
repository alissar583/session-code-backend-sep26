
@extends('layouts.app')

@section('title', 'Edit Space | Center Booking')
@section('page-heading', 'Edit Space')

@section('content')

<div style="margin-bottom:25px;">
    <h1 class="page-title">Edit Space</h1>
    <p class="page-description">
        Update the information and settings of this space.
    </p>
</div>

<div class="card">

    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">{{ $space->name }}</h3>
            <p class="page-description">Space ID: #{{ $space->id }}</p>
        </div>

        @if($space->status === 'Available')
            <span class="btn btn-success">Available</span>
        @else
            <span class="btn btn-danger">Maintenance</span>
        @endif
    </div>

    <form action="{{ route('spaces.update', $space) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label>Center</label>

                <select name="center_id" required>
                    @foreach($centers as $center)
                        <option value="{{ $center->id }}"
                            {{ old('center_id', $space->center_id) == $center->id ? 'selected' : '' }}>
                            {{ $center->name }}
                        </option>
                    @endforeach
                </select>

                @error('center_id')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Space Name</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $space->name) }}"
                       required>

                @error('name')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Space Type</label>

                <input type="text"
                       name="type"
                       value="{{ old('type', $space->type) }}"
                       required>

                @error('type')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Maximum Capacity</label>

                <input type="number"
                       name="maximum_capacity"
                       min="1"
                       value="{{ old('maximum_capacity', $space->maximum_capacity) }}"
                       required>

                @error('maximum_capacity')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Hourly Price</label>

                <input type="number"
                       name="hourly_price"
                       min="0"
                       step="0.01"
                       value="{{ old('hourly_price', $space->hourly_price) }}"
                       required>

                @error('hourly_price')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status" required>
                    <option value="Available"
                        {{ old('status', $space->status) === 'Available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="Maintenance"
                        {{ old('status', $space->status) === 'Maintenance' ? 'selected' : '' }}>
                        Maintenance
                    </option>
                </select>

                @error('status')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group" style="grid-column:1 / -1;">
                <label>Description</label>

                <textarea name="description"
                          rows="4"
                          placeholder="Describe this space...">{{ old('description', $space->description) }}</textarea>

                @error('description')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>

            <a href="{{ route('spaces.index') }}" class="btn btn-light">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection
