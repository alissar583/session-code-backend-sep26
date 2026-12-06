<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Center;
use Illuminate\Http\Request;

class CenterController extends Controller
{
     public function index()
    {
        $centers = Center::latest()->paginate(10);

        return view('centers.index', compact('centers'));
    }

    public function create()
    {
        return view('centers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'contact_number' => ['required', 'string', 'max:30'],
            'status' => ['required', 'in:Active,Inactive'],
        ]);

        Center::create($validated);

        return redirect()
            ->route('centers.index')
            ->with('success', 'Center created successfully.');
    }
    public function show(Center $center)
    {
        $center->load('spaces');

        return view('centers.show', compact('center'));
    }

    public function edit(Center $center)
    {
        return view('centers.edit', compact('center'));
    }

    public function update(Request $request, Center $center)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'contact_number' => ['required', 'string', 'max:30'],
            'status' => ['required', 'in:Active,Inactive'],
        ]);

        $center->update($validated);

        return redirect()
            ->route('centers.index')
            ->with('success', 'Center updated successfully.');
    }

    public function destroy(Center $center)
    {
        if ($center->spaces()->exists()) {
            return redirect()
                ->route('centers.index')
                ->with('error', 'Cannot delete a center that has spaces.');
        }

        $center->delete();

        return redirect()
            ->route('centers.index')
            ->with('success', 'Center deleted successfully.');
    }
}
