<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Center;

class CenterController extends Controller
{
    // GET /api/centers
    public function index()
    {
        $centers = Center::where('status', 'Active')
            ->withCount([
                'spaces' => function ($query) {
                    $query->where('status', 'Available');
                }
            ])
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Centers retrieved successfully.',
            'centers' => $centers,
        ]);
    }

    // GET /api/centers/{center}
    public function show(Center $center)
    {
        if ($center->status !== 'Active') {
            return response()->json([
                'message' => 'This center is not available.',
            ], 404);
        }

        $center->load([
            'spaces' => function ($query) {
                $query->where('status', 'Available');
            }
        ]);

        return response()->json([
            'message' => 'Center details retrieved successfully.',
            'center' => $center,
        ]);
    }
}
