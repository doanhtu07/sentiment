<?php

namespace App\Console\Commands;

use App\Jobs\GetXPostsJob;
use Illuminate\Console\Command;

class GetXPostsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:post:get:x';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get new posts from X';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        GetXPostsJob::dispatch();
    }
}
