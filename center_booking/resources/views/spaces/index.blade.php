
@extends('layouts.app')

@section('title', 'Spaces | Center Booking')
@section('page-heading', 'Spaces Management')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
    <div>
        <h1 class="page-title">Spaces Management</h1>
        <p class="page-description">Manage all spaces available in your centers.</p>
    </div>

    <a href="{{ route('spaces.create') }}" class="btn btn-primary">
        + Add New Space
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-header">
        <div>
            <h3 style="margin:0 0 7px;">All Spaces</h3>
            <p class="page-description">View and manage registered spaces.</p>
        </div>

        <span class="btn btn-light">{{ $spaces->total() }} Total Spaces</span>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Space</th>
                    <th>Center</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Hourly Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($spaces as $space)
                    <tr>
                        <td>{{ $space->id }}</td>

                        <td>
                            <strong>{{ $space->name }}</strong>
                        </td>

                        <td>{{ $space->center->name ?? 'N/A' }}</td>

                        <td>{{ $space->type }}</td>

                        <td>{{ $space->maximum_capacity }} People</td>

                        <td>{{ number_format($space->hourly_price, 2) }}</td>

                        <td>
                            @if($space->status === 'Available')
                                <span class="btn btn-success">Available</span>
                            @else
                                <span class="btn btn-danger">Maintenance</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('spaces.show', $space) }}" class="action-link">
                                    View
                                </a>

                                <a href="{{ route('spaces.edit', $space) }}" class="action-link">
                                    Edit
                                </a>

                                <form action="{{ route('spaces.destroy', $space) }}"
                                      method="POST"
                                      class="inline-form"
                                      onsubmit="return confirm('Are you sure you want to delete this space?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-link"
                                            style="color:#d94b58; background:none; border:0; cursor:pointer;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:35px;">
                            No spaces found.
                            <a href="{{ route('spaces.create') }}">Add your first space</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $spaces->links() }}
</div>

@endsection
