<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\ArticleRepository;

/**
 * Article Controller
 *
 * Handles HTTP requests related to news articles.
 * Provides endpoints for retrieving and filtering articles.
 */
class ArticleController extends Controller
{
    /**
     * Display a listing of articles.
     *
     * Retrieves paginated articles with optional filtering and search capabilities.
     *
     * @param Request $request The HTTP request instance
     * @param ArticleRepository $repo The article repository instance
     *
     * @return \Illuminate\Http\JsonResponse JSON response with articles data
     */
    public function index(Request $request, ArticleRepository $repo)
    {
        $filters = $request->only(['search', 'source', 'author', 'date', 'category', 'per_page']);

        return response()->json([
            'status' => true,
            'message' => 'Articles retrieved successfully',
            'data' => $repo->search($filters)
        ]);
    }
}
