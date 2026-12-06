
@extends('layouts.app')

@section('title', 'Edit Center | Center Booking')
@section('page-heading', 'Edit Center')

@section('content')

    <div class="page-title">Edit Center</div>
    <p class="page-description">Update the center information.</p>

    <div class="card">
        <form action="{{ route('centers.update', $center) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Center Name</label>
                    <input type="text" name="name" value="{{ old('name', $center->name) }}" required>
                    @error('name') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number', $center->contact_number) }}" required>
                    @error('contact_number') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address', $center->address) }}" required>
                    @error('address') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="{{ old('city', $center->city) }}" required>
                    @error('city') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Country</label>
                    <input type="text" name="country" value="{{ old('country', $center->country) }}" required>
                    @error('country') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Active" {{ old('status', $center->status) === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status', $center->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Latitude</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude', $center->latitude) }}">
                    @error('latitude') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Longitude</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude', $center->longitude) }}">
                    @error('longitude') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Description</label>
                    <textarea name="description" rows="4">{{ old('description', $center->description) }}</textarea>
                    @error('description') <small>{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('centers.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>

@endsection
