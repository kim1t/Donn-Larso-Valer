<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ArtGallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArtGalleryController extends Controller
{
    // Retrieve all art galleries
    public function index(): JsonResponse
    {
        $artgalleries = ArtGallery::all();

        return response()->json([
            'message' => 'Art galleries retrieved successfully',
            'data' => $artgalleries,
        ], 200);
    }

    // Retrieve one art gallery
    public function show($id): JsonResponse
    {
        $artgallery = ArtGallery::find($id);

        if (! $artgallery) {
            return response()->json([
                'message' => 'Art gallery not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Art gallery retrieved successfully',
            'data' => $artgallery,
        ], 200);
    }

    // Create an art gallery
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $artgallery = ArtGallery::create($validated);

        return response()->json([
            'message' => 'Art gallery created successfully',
            'data' => $artgallery,
        ], 201);
    }

    // Update an art gallery
    public function update(Request $request, $id)
    {
        $artgallery = ArtGallery::find($id);

        if (! $artgallery) {
            return response()->json([
                'message' => 'Art gallery not found',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'location' => 'sometimes|nullable|string|max:255',
            'logo' => 'sometimes|nullable|string|max:255',
        ]);

        $artgallery->update($validated);

        return response()->json([
            'message' => 'Art gallery updated successfully',
            'data' => $artgallery,
        ], 200);
    }

    // Delete an art gallery
    public function destroy($id)
    {
        $artgallery = ArtGallery::find($id);

        if (! $artgallery) {
            return response()->json([
                'message' => 'Art gallery not found',
            ], 404);
        }

        $artgallery->delete();

        return response()->json([
            'message' => 'Art gallery deleted successfully',
        ], 200);
    }
}
