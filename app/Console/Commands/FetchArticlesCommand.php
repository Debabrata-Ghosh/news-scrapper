<?php

namespace App\Console\Commands;

use App\Jobs\FetchArticlesJob;
use Illuminate\Console\Command;

/**
 * Fetch Articles Command
 *
 * Console command to dispatch the job for fetching articles.
 */
class FetchArticlesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:articles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch and aggregate articles from news providers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        FetchArticlesJob::dispatch();
        $this->info('Articles fetching job dispatched.');
    }
}
