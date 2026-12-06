
@extends('layouts.app')

@section('title', 'Employees | Center Booking')
@section('page-heading', 'Employees')

@section('content')

    <div class="page-title">Employees Management</div>
    <p class="page-description">Manage the employees who have access to the system.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h3>All Employees</h3>
                <p class="page-description">View and manage system employees.</p>
            </div>

            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                + Add Employee
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Job Title</th>
                        <th>Hire Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td><strong>{{ $employee->user->name }}</strong></td>
                            <td>{{ $employee->user->email }}</td>
                            <td>{{ $employee->job_title }}</td>
                            <td>{{ $employee->hire_date }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('employees.show', $employee) }}" class="action-link">
                                        View
                                    </a>

                                    <a href="{{ route('employees.edit', $employee) }}" class="action-link">
                                        Edit
                                    </a>

                                    <form action="{{ route('employees.destroy', $employee) }}"
                                          method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-link">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $employees->links() }}
    </div>

@endsection
