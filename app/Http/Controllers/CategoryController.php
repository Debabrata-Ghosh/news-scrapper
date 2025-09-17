<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

/**
 * Category Controller
 *
 * Handles HTTP requests related to article categories.
 * Provides endpoints for retrieving and searching article categories.
 */
class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     *
     * Retrieves paginated list of unique article categories with optional search functionality.
     * Filters out null and empty category values, then returns alphabetically sorted results.
     *
     * @param Request $request The HTTP request instance
     *
     * @return \Illuminate\Http\JsonResponse JSON response with categories data
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $query = Article::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->select('category');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('category', 'like', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('category')
            ->paginate($perPage);

        $categories->getCollection()->transform(function ($item) {
            return $item->category;
        });

        return response()->json([
            'status' => true,
            'message' => 'Categories retrieved successfully',
            'data' => $categories,
        ]);
    }
}