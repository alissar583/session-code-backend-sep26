
@extends('layouts.app')

@section('title', 'Employee Details | Center Booking')
@section('page-heading', 'Employee Details')

@section('content')

    <div class="page-title">{{ $employee->user->name }}</div>
    <p class="page-description">Employee account and job information.</p>

    <div class="card">
        <div class="card-header">
            <h3>Employee Information</h3>

            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">
                Edit Employee
            </a>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <small>Full Name</small>
                <strong>{{ $employee->user->name }}</strong>
            </div>

            <div class="detail-item">
                <small>Email Address</small>
                <strong>{{ $employee->user->email }}</strong>
            </div>

            <div class="detail-item">
                <small>Job Title</small>
                <strong>{{ $employee->job_title }}</strong>
            </div>

            <div class="detail-item">
                <small>Hire Date</small>
                <strong>{{ $employee->hire_date }}</strong>
            </div>

            <div class="detail-item">
                <small>Phone Number</small>
                <strong>{{ $employee->user->phone_number ?: 'Not provided' }}</strong>
            </div>

            <div class="detail-item">
                <small>Address</small>
                <strong>{{ $employee->user->address ?: 'Not provided' }}</strong>
            </div>

            <div class="detail-item">
                <small>Account Type</small>
                <strong>{{ ucfirst($employee->user->type) }}</strong>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('employees.index') }}" class="btn btn-light">
                Back to Employees
            </a>
        </div>
    </div>

@endsection
