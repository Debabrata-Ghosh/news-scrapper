<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Source;
use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

/**
 * New York Times API Service
 *
 * Fetches articles from NYT Top Stories API.
 * Implements NewsProvider for standardized data fetching.
 */
class NytApiService implements NewsProvider
{
    protected $client;
    protected $apiKey;
    protected $id;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('NYT_API_KEY');
        $this->id = Source::where('name', 'New York Times')->first()->id;
    }

    public function fetchArticles(): array
    {
        $articles = [];

        try {
            // Last stored article timestamp
            $lastFetched = Article::where('source_id', $this->id)->max('published_at');
            $lastFetchedTime = $lastFetched ? Carbon::parse($lastFetched) : null;

            $response = $this->client->get('https://api.nytimes.com/svc/topstories/v2/home.json', [
                'query' => [
                    'api-key' => $this->apiKey,
                ],
            ]);

            $data = json_decode($response->getBody(), true);

            if (($data['status'] ?? null) !== 'OK') {
                throw new Exception('NYT API request failed: ' . ($data['fault']['faultstring'] ?? 'Unknown error'));
            }

            foreach ($data['results'] as $item) {
                $publishedAt = isset($item['published_date'])
                    ? Carbon::parse($item['published_date'])
                    : now();

                // Skip already stored articles
                if ($lastFetchedTime && $publishedAt->lessThanOrEqualTo($lastFetchedTime)) {
                    continue;
                }

                $articles[] = [
                    'title' => $item['title'] ?? null,
                    'description' => $item['abstract'] ?? null,
                    'content' => $item['abstract'] ?? null,
                    'category' => $item['section'] ?? null,
                    'author' => $item['byline'] ?? null,
                    'source_id' => $this->id,
                    'published_at' => $publishedAt->setTimezone('UTC'),
                    'url' => $item['url'] ?? null,
                    'image_url' => $item['multimedia'][0]['url'] ?? null,
                ];
            }

            return $articles;

        } catch (RequestException $e) {
            throw new Exception('Failed to fetch from NYT API: ' . $e->getMessage());
        }
    }
}
