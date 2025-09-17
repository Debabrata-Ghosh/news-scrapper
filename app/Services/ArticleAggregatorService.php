<?php

namespace App\Services;

use App\Models\Article;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Article Aggregator Service
 *
 * Aggregates articles from multiple news providers, deduplicates them,
 * and saves/updates them in the database.
 */
class ArticleAggregatorService
{
    /**
     * List of news provider services.
     *
     * @var array
     */
    protected $providers;

    /**
     * Constructor.
     *
     * Initializes the list of news providers.
     */
    public function __construct()
    {
        // Instantiate provider services
        $this->providers = [
            new NewsApiOrgService(),
            new GuardianApiService(),
            new NytApiService(),
            new BbcApiService(),
        ];
    }

    /**
     * Aggregate articles from all providers.
     *
     * Fetches articles from each provider, deduplicates by URL,
     * and saves/updates them in the database.
     *
     * @return void
     */
    public function aggregate(): void
    {
        $allArticles = [];

        // Fetch articles from each provider
        foreach ($this->providers as $provider) {
            try {
                $articles = $provider->fetchArticles();
                $allArticles = array_merge($allArticles, $articles);
                Log::info('Fetched ' . count($articles) . ' articles from ' . get_class($provider));
            } catch (Exception $e) {
                // Log the error and continue with other providers
                Log::error('Failed to fetch from ' . get_class($provider) . ': ' . $e->getMessage());
            }
        }

        // Deduplicate articles by URL
        $uniqueArticles = [];
        foreach ($allArticles as $article) {
            $url = $article['url'];
            if ($url && !isset($uniqueArticles[$url])) {
                $uniqueArticles[$url] = $article;
            }
        }

        // Save or update articles in the database
        foreach ($uniqueArticles as $articleData) {
            try {
                Article::updateOrCreate(
                    ['url' => $articleData['url']],
                    $articleData
                );
            } catch (Exception $e) {
                Log::error('Failed to save article: ' . $e->getMessage(), $articleData);
            }
        }

        Log::info('Aggregated and saved ' . count($uniqueArticles) . ' unique articles.');
    }
}
