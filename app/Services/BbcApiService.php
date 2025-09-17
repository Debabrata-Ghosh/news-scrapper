<?php

namespace App\Services;

use App\Models\Source;
use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class BbcApiService implements NewsProvider
{
    /**
     * HTTP client instance.
     *
     * @var Client
     */
    protected $client;

    /**
     * API key for MediaStack.
     *
     * @var string
     */
    protected $apiKey;

    /**
     * Source ID for BBC News.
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
        $this->apiKey = env('BBC_API_KEY');
        $this->id = Source::where('name', 'BBC News')->first()->id;
    }

    /**
     * Fetch articles from BBC News via MediaStack.
     *
     * Retrieves recent articles from BBC News using MediaStack API and normalizes the data.
     *
     * @return array
     * @throws Exception
     */
    public function fetchArticles(): array
    {
        Log::info('Fetching articles from BBC News via MediaStack API');
        $articles = [];
        $offset = 0;
        $limit = 25;

        try {
            do {
                $response = $this->client->get('http://api.mediastack.com/v1/news', [
                    'query' => [
                        'access_key' => $this->apiKey,
                        'sources' => 'bbc',
                        'languages' => 'en',
                        'limit' => $limit,
                        'offset' => $offset,
                        'sort' => 'published_desc',
                    ]
                ]);

                $data = json_decode($response->getBody(), true);

                // Check if the response has the expected structure
                if (!isset($data['data'])) {
                    Log::warning('Unexpected MediaStack API response structure', ['response' => $data]);
                    break;
                }

                // Process each article in the data array
                foreach ($data['data'] as $item) {
                    $articles[] = [
                        'title' => $item['title'] ?? null,
                        'description' => $item['description'] ?? null,
                        'content' => $item['description'] ?? null, // Using description as content
                        'category' => $item['category'] ?? null,
                        'author' => $item['author'] ?? null,
                        'source_id' => $this->id,
                        'published_at' => isset($item['published_at'])
                            ? Carbon::parse($item['published_at'])->setTimezone('UTC')
                            : now(),
                        'url' => $item['url'] ?? null,
                        'image_url' => $item['image'] ?? null,
                    ];
                }

                // Check if we have more pages to fetch
                $totalResults = $data['pagination']['total'] ?? 0;
                $currentCount = count($data['data']);
                $offset += $currentCount;

                // Stop if we've fetched all articles or if no more data
                if ($offset >= $totalResults || $currentCount === 0) {
                    break;
                }

                // Add a small delay to be respectful to the API
                sleep(1);

            } while (count($articles) < 100); // Limit to 100 articles per fetch

            Log::info('Fetched ' . count($articles) . ' articles from BBC News via MediaStack');
            return $articles;

        } catch (RequestException $e) {
            Log::error('Failed to fetch from MediaStack API: ' . $e->getMessage());
            throw new Exception('Failed to fetch from BBC News via MediaStack: ' . $e->getMessage());
        }
    }
}
