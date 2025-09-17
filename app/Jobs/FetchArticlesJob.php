<?php

namespace App\Jobs;

use App\Services\ArticleAggregatorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Fetch Articles Job
 *
 * Queued job to fetch and aggregate articles from news providers.
 */
class FetchArticlesJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * Calls the ArticleAggregatorService to fetch and save articles.
     */
    public function handle(): void
    {
        $aggregator = app(ArticleAggregatorService::class);
        $aggregator->aggregate();
    }
}
