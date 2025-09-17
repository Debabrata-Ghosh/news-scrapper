<?php

namespace App\Repositories;

use App\Models\Article;
use App\Models\Source;

/**
 * Article Repository
 *
 * Handles data access and business logic for Article model operations.
 * Provides methods for storing and searching articles with proper relationships.
 */
class ArticleRepository
{
    /**
     * Store a new article or update existing one.
     *
     * Creates or updates an article based on URL uniqueness. Handles source relationship
     * by creating the source if it doesn't exist and linking it to the article.
     *
     * @param array $data Article data including title, description, author, etc.
     *
     * @return \App\Models\Article The created or updated article instance
     */
    public function store(array $data)
    {
        // Handle source relationship
        if (isset($data['source'])) {
            $source = Source::firstOrCreate(
                ['name' => $data['source']],
                ['base_url' => $this->getBaseUrlForSource($data['source'])]
            );
            $data['source_id'] = $source->id;
            unset($data['source']);
        }

        return Article::updateOrCreate(
            ['url' => $data['url']],
            $data
        );
    }

    /**
     * Get base URL for a news source.
     *
     * Returns the appropriate base URL for a given news source name.
     * Used when creating new source records.
     *
     * @param string $sourceName The name of the news source
     *
     * @return string The base URL for the source, or empty string if not found
     */
    private function getBaseUrlForSource(string $sourceName): string
    {
        $baseUrls = [
            'NewsAPI' => 'https://newsapi.org',
            'The Guardian' => 'https://www.theguardian.com',
            'New York Times' => 'https://www.nytimes.com',
            'BBC News' => 'https://www.bbc.com',
            'NewsAPI.org' => 'https://newsapi.org',
        ];

        return $baseUrls[$sourceName] ?? '';
    }

    /**
     * Search and filter articles with pagination.
     *
     * Performs advanced search across multiple fields including title, description,
     * author, category, and source name. Supports individual field filtering
     * and date-based filtering.
     *
     * @param array $filters Search and filter parameters
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated article results
     */
    public function search($filters = [])
    {
        $query = Article::select('source_id', 'author', 'category', 'title', 'description', 'url', 'published_at')
            ->with('source', function ($query) {
                $query->select('id', 'name', 'base_url');
            });

        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhereHas('source', function ($sourceQuery) use ($search) {
                      $sourceQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if (isset($filters['source']) && !empty($filters['source'])) {
            $query->whereHas('source', function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['source']}%");
            });
        }

        if (isset($filters['author']) && !empty($filters['author'])) {
            $query->where('author', 'like', "%{$filters['author']}%");
        }

        if (isset($filters['category']) && !empty($filters['category'])) {
            $query->where('category', 'like', "%{$filters['category']}%");
        }

        if (isset($filters['date']) && !empty($filters['date'])) {
            $query->whereDate('published_at', $filters['date']);
        }

        $perPage = $filters['per_page'] ?? 20;
        return $query->latest('published_at')->paginate($perPage);
    }
}
