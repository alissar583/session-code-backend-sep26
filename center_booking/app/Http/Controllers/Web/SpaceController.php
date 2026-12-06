<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\Space;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function index()
    {
        $spaces = Space::with('center')
            ->latest()
            ->paginate(10);

        return view('spaces.index', compact('spaces'));
    }

    public function create()
    {
        $centers = Center::orderBy('name')->get();

        return view('spaces.create', compact('centers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'center_id' => ['required', 'exists:centers,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', 'max:255'],
            'maximum_capacity' => ['required', 'integer', 'min:1'],
            'hourly_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Available,Maintenance'],
        ]);

        Space::create($validated);

        return redirect()
            ->route('spaces.index')
            ->with('success', 'Space created successfully.');
    }

    public function show(Space $space)
    {
        $space->load('center')->loadCount('bookings');

        return view('spaces.show', compact('space'));
    }

    public function edit(Space $space)
    {
        $centers = Center::orderBy('name')->get();

        return view('spaces.edit', compact('space', 'centers'));
    }

    public function update(Request $request, Space $space)
    {
        $validated = $request->validate([
            'center_id' => ['required', 'exists:centers,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', 'max:255'],
            'maximum_capacity' => ['required', 'integer', 'min:1'],
            'hourly_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Available,Maintenance'],
        ]);

        $space->update($validated);

        return redirect()
            ->route('spaces.index')
            ->with('success', 'Space updated successfully.');
    }

    public function destroy(Space $space)
    {
        if ($space->bookings()->exists()) {
            return redirect()
                ->route('spaces.index')
                ->with('error', 'Cannot delete a space that has bookings.');
        }

        $space->delete();

        return redirect()
            ->route('spaces.index')
            ->with('success', 'Space deleted successfully.');
    }
}
