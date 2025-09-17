<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Source;
use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

/**
 * The Guardian API Service
 *
 * Fetches articles from The Guardian API.
 * Implements NewsProvider for standardized data fetching.
 */
class GuardianApiService implements NewsProvider
{
    /**
     * HTTP client instance.
     *
     * @var Client
     */
    protected $client;

    /**
     * API key for The Guardian.
     *
     * @var string
     */
    protected $apiKey;

    /**
     * id for The Guardian.
     *
     * @var string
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
        $this->apiKey = env('GUARDIAN_API_KEY');
        $this->id = Source::where('name', 'The Guardian')->first()->id;
    }

    /**
     * Fetch articles from The Guardian API.
     *
     * Retrieves recent articles and normalizes the data.
     *
     * @return array An array of normalized article data.
     * @throws Exception If the API request fails.
     */
    public function fetchArticles(): array
    {
        $articles = [];
        $page = 1;

        try {
            $lastFetched = Article::where('source_id', $this->id)
                ->max('published_at');
            do {
                $response = $this->client->get('https://content.guardianapis.com/search', [
                    'query' => [
                        'from-date' => $lastFetched
                            ? Carbon::parse($lastFetched)->format('Y-m-d\TH:i:s\Z')
                            : Carbon::now()->subMinutes(15)->format('Y-m-d\TH:i:s\Z'),
                        'api-key' => $this->apiKey,
                        'page-size' => 10,
                        'page' => $page,
                        'order-by' => 'newest',
                    ],
                ]);

                $data = json_decode($response->getBody(), true);

                if ($data['response']['status'] !== 'ok') {
                    throw new Exception('Guardian API request failed');
                }
                foreach ($data['response']['results'] as $item) {
                    $articles[] = [
                        'title' => $item['webTitle'] ?? null,
                        'description' => $item['fields']['trailText'] ?? null,
                        'content' => $item['fields']['body'] ?? null,
                        'category' => $item['sectionName'] ?? null,
                        'author' => $item['fields']['byline'] ?? null,
                        'source_id' => $this->id,
                        'published_at' => isset($item['webPublicationDate'])
                            ? Carbon::parse($item['webPublicationDate'])->setTimezone('UTC')
                            : now(),
                        'url' => $item['webUrl'] ?? null,
                        'image_url' => $item['fields']['thumbnail'] ?? null,
                    ];
                }

                $page++;
            } while ($page <= $data['response']['pages']);

            return $articles;
        } catch (RequestException $e) {
            throw new Exception('Failed to fetch from The Guardian API: ' . $e->getMessage());
        }
    }
}
