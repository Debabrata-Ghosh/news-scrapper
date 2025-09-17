<?php

namespace App\Services;

use App\Models\Source;
use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class NewsApiOrgService implements NewsProvider
{
    /**
     * HTTP client instance.
     *
     * @var Client
     */
    protected $client;

    /**
     * API key for NewsAPI.org.
     *
     * @var string
     */
    protected $apiKey;

    /**
     * Source ID for NewsAPI.org.
     *
     * @var int
     */
    protected $id;

    /**
     * Constructor.
     *
     * Initializes the HTTP client and loads the API key from environment.
     */
    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('NEWSAPI_ORG_KEY');
        $this->id = Source::where('name', 'NewsAPI.org')->first()->id;
    }

    /**
     * Fetch articles from NewsAPI.org.
     *
     * Retrieves recent articles and normalizes the data.
     *
     * @return array
     * @throws Exception
     */
    public function fetchArticles(): array
    {
        $articles = [];
        $page = 1;

        try {
            // Get last fetched article date for incremental fetch
            $lastFetched = null;

            $fromDate = $lastFetched
                ? Carbon::parse($lastFetched)->format('Y-m-d\TH:i:s\Z')
                : Carbon::now()->subMinutes(15)->format('Y-m-d\TH:i:s\Z');

            do {
                $response = $this->client->get('https://newsapi.org/v2/top-headlines', [
                    'query' => [
                        'from' => $fromDate,
                        'sortBy' => 'publishedAt',
                        'language' => 'en',
                        'pageSize' => 100,
                        'page' => $page,
                        'apiKey' => $this->apiKey,
                    ],
                ]);

                $data = json_decode($response->getBody(), true);

                if ($data['status'] !== 'ok') {
                    throw new Exception('NewsAPI.org request failed: ' . ($data['message'] ?? 'Unknown error'));
                }

                foreach ($data['articles'] as $item) {
                    $articles[] = [
                        'title' => $item['title'] ?? null,
                        'description' => $item['description'] ?? null,
                        'content' => $item['content'] ?? null,
                        'category' => null, // NewsAPI does not provide category
                        'author' => $item['author'] ?? null,
                        'source_id' => $this->id,
                        'published_at' => isset($item['publishedAt'])
                            ? Carbon::parse($item['publishedAt'])->setTimezone('UTC')
                            : now(),
                        'url' => $item['url'] ?? null,
                        'image_url' => $item['urlToImage'] ?? null,
                    ];
                }

                $page++;
                $totalPages = ceil(($data['totalResults'] ?? 0) / 100);
            } while ($page <= $totalPages);

            return $articles;
        } catch (RequestException $e) {
            throw new Exception('Failed to fetch from NewsAPI.org: ' . $e->getMessage());
        }
    }
}
