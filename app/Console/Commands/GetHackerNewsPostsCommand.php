<?php

namespace App\Console\Commands;

use App\Jobs\GetHackerNewsPostsJob;
use Illuminate\Console\Command;

class GetHackerNewsPostsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:post:get:hacker-news 
                            {query=t-mobile : The search query}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get new comments from Hacker News related to a query';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $query = $this->argument('query');

        // Dispatch the job
        GetHackerNewsPostsJob::dispatch($query);

        $this->info("Hacker News comments fetch job dispatched for query: {$query}");
    }
}
