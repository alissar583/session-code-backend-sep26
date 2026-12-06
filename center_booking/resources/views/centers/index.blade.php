
@extends('layouts.app')

@section('title', 'Centers | Center Booking')
@section('page-heading', 'Centers')

@section('content')

    <div class="page-title">Centers Management</div>
    <p class="page-description">Manage all centers in the system.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h3>All Centers</h3>
                <p class="page-description">View, edit and manage centers.</p>
            </div>

            <a href="{{ route('centers.create') }}" class="btn btn-primary">
                + Add Center
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($centers as $center)
                        <tr>
                            <td><strong>{{ $center->name }}</strong></td>
                            <td>{{ $center->city }}</td>
                            <td>{{ $center->country }}</td>
                            <td>{{ $center->contact_number }}</td>
                            <td>
                                <span class="btn {{ $center->status === 'Active' ? 'btn-success' : 'btn-danger' }}">
                                    {{ $center->status }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('centers.show', $center) }}" class="action-link">
                                        View
                                    </a>

                                    <a href="{{ route('centers.edit', $center) }}" class="action-link">
                                        Edit
                                    </a>

                                    <form action="{{ route('centers.destroy', $center) }}"
                                          method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Are you sure you want to delete this center?')">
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
                            <td colspan="6">No centers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $centers->links() }}
    </div>

@endsection
