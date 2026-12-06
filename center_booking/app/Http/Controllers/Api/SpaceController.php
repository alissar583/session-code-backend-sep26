<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\Space;

class SpaceController extends Controller
{
    // GET /api/centers/{center}/spaces
    public function index(Center $center)
    {
        if ($center->status !== 'Active') {
            return response()->json([
                'message' => 'This center is not available.',
            ], 404);
        }

        $spaces = $center->spaces()
            ->where('status', 'Available')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Spaces retrieved successfully.',
            'spaces' => $spaces,
        ]);
    }

    // GET /api/spaces/{space}
    public function show(Space $space)
    {
        $space->load('center');

        if (
            !$space->center ||
            $space->center->status !== 'Active' ||
            $space->status !== 'Available'
        ) {
            return response()->json([
                'message' => 'This space is not available.',
            ], 404);
        }

        return response()->json([
            'message' => 'Space details retrieved successfully.',
            'space' => $space,
        ]);
    }
}
