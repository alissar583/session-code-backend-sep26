
@extends('layouts.app')

@section('title', 'Add Center | Center Booking')
@section('page-heading', 'Add Center')

@section('content')

    <div class="page-title">Create New Center</div>
    <p class="page-description">Enter the center information below.</p>

    <div class="card">
        <form action="{{ route('centers.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label>Center Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number') }}" required>
                    @error('contact_number') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" required>
                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="{{ old('city') }}" required>
                    @error('city') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Country</label>
                    <input type="text" name="country" value="{{ old('country') }}" required>
                    @error('country') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Active" {{ old('status') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Latitude (Optional)</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude') }}">
                    @error('latitude') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Longitude (Optional)</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude') }}">
                    @error('longitude') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Description</label>
                    <textarea name="description" rows="4">{{ old('description') }}</textarea>
                    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Center</button>
                <a href="{{ route('centers.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>

@endsection
