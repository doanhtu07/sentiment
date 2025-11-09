<?php

namespace App\Console\Commands;

use App\Jobs\GetRedditPostsJob;
use Illuminate\Console\Command;

class GetRedditPostsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:post:get:reddit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get new posts from Reddit';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        GetRedditPostsJob::dispatch();
    }
}
