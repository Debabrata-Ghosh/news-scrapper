<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

/**
 * Author Controller
 *
 * Handles HTTP requests related to article authors.
 * Provides endpoints for retrieving and searching article authors.
 */
class AuthorController extends Controller
{
    /**
     * Display a listing of authors.
     *
     * Retrieves paginated list of unique article authors with optional search functionality.
     * Filters out null and empty author values, then returns sorted results.
     *
     * @param Request $request The HTTP request instance
     *
     * @return \Illuminate\Http\JsonResponse JSON response with authors data
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $query = Article::whereNotNull('author')
            ->where('author', '!=', '')
            ->distinct()
            ->select('author');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('author', 'like', '%' . $request->search . '%');
        }

        $authors = $query->orderBy('author')
            ->paginate($perPage);

        $authors->getCollection()->transform(function ($item) {
            return $item->author;
        });

        return response()->json([
            'status' => true,
            'message' => 'Authors retrieved successfully',
            'data' => $authors,
        ]);
    }
}
