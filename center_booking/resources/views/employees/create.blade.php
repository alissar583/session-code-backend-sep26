
@extends('layouts.app')

@section('title', 'Add Employee | Center Booking')
@section('page-heading', 'Add Employee')

@section('content')

    <div class="page-title">Create New Employee</div>
    <p class="page-description">Enter the employee account and job information.</p>

    <div class="card">
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                    @error('password') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}">
                    @error('phone_number') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address') }}">
                    @error('address') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Job Title</label>
                    <input type="text" name="job_title" value="{{ old('job_title') }}" required>
                    @error('job_title') <small>{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Hire Date</label>
                    <input type="date" name="hire_date" value="{{ old('hire_date') }}" required>
                    @error('hire_date') <small>{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>

@endsection
