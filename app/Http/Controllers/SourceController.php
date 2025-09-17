<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;

/**
 * Source Controller
 *
 * Handles HTTP requests related to news sources.
 * Provides endpoints for retrieving and searching news sources.
 */
class SourceController extends Controller
{
    /**
     * Display a listing of sources.
     *
     * Retrieves paginated list of news sources with optional search functionality.
     * Returns sources sorted alphabetically by name.
     *
     * @param Request $request The HTTP request instance
     *
     * @return \Illuminate\Http\JsonResponse JSON response with sources data
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $query = Source::select('name');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $sources = $query->orderBy('name')
            ->paginate($perPage);

        $sources->getCollection()->transform(function ($item) {
            return $item->name;
        });

        return response()->json([
            'status' => true,
            'message' => 'Sources retrieved successfully',
            'data' => $sources,
        ]);
    }
}