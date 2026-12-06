
@extends('layouts.app')

@section('title', 'Add Space | Center Booking')
@section('page-heading', 'Add New Space')

@section('content')

<div style="margin-bottom:25px;">
    <h1 class="page-title">Create New Space</h1>
    <p class="page-description">
        Add a new space and assign it to one of your centers.
    </p>
</div>

<div class="card">

    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">Space Information</h3>
            <p class="page-description">Enter the details below to create a space.</p>
        </div>
    </div>

    <form action="{{ route('spaces.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Center</label>

                <select name="center_id" required>
                    <option value="">Choose a center</option>

                    @foreach($centers as $center)
                        <option value="{{ $center->id }}"
                            {{ old('center_id') == $center->id ? 'selected' : '' }}>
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
                       value="{{ old('name') }}"
                       placeholder="Example: Meeting Room A"
                       required>

                @error('name')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Space Type</label>

                <input type="text"
                       name="type"
                       value="{{ old('type') }}"
                       placeholder="Meeting Room, Hall, Training Room..."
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
                       value="{{ old('maximum_capacity') }}"
                       placeholder="Example: 20"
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
                       value="{{ old('hourly_price') }}"
                       placeholder="Example: 25.00"
                       required>

                @error('hourly_price')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status" required>
                    <option value="Available"
                        {{ old('status', 'Available') === 'Available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="Maintenance"
                        {{ old('status') === 'Maintenance' ? 'selected' : '' }}>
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
                          placeholder="Describe this space...">{{ old('description') }}</textarea>

                @error('description')
                    <small style="color:#d94b58;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Create Space
            </button>

            <a href="{{ route('spaces.index') }}" class="btn btn-light">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection
