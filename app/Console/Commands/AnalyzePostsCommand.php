<?php

namespace App\Console\Commands;

use App\Jobs\AnalyzePostJob;
use App\Models\Post;
use Illuminate\Console\Command;

class AnalyzePostsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:post:analyze';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyze new posts using AI Sentiment Analysis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $posts = Post::where('status', 'new')
            ->where('platform', 'hacker_news')
            ->get();

        foreach ($posts as $post) {
            AnalyzePostJob::dispatch($post);
        }
    }
}
