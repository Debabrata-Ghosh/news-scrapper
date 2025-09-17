<?php

namespace App\Services;

/**
 * News Provider Interface
 *
 * Defines the contract for news data providers. All news sources must implement
 * this interface to ensure consistent data fetching across different providers.
 * Provides a standardized way to retrieve articles from various news APIs.
 */
interface NewsProvider
{
    /**
     * Fetch articles from the news provider.
     *
     * Retrieves articles from the specific news source and normalizes the data
     * into a consistent format for storage and processing.
     *
     * @return array An array of normalized article data with standardized fields
     */
    public function fetchArticles(): array;
}