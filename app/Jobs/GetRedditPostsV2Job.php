<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class GetRedditPostsV2Job implements ShouldQueue
{
    use Queueable;

    private string $platform = 'reddit';
    private string $requestUrl = 'https://api.pullpush.io/reddit/search/submission';

    private string $query = 'tmobile';
    private string $langId = 'en';
    private int|null $before = null; // Epoch timestamp
    private int $limit = 100;

    private int $queryCount = 0;
    private int|null $maxQueryCount = 5;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @throws ConnectionException
     */
    public function handle(): void
    {
        // Call Reddit API to get all recent posts
        while (true) {
            // May make multiple requests to get all pages, until the page we got last before
            // We know the page when we encounter the same platform_post_id that exists in the database

            $this->queryCount++;

            if ($this->maxQueryCount !== null && $this->queryCount > $this->maxQueryCount) {
                break;
            }

            $requestParams = [
                'q' => $this->query,
                'lang_id' => $this->langId,
                'limit' => $this->limit,
            ];

            if ($this->before !== null) {
                $requestParams['before'] = $this->before;
            }

            $response = Http::get($this->requestUrl, $requestParams);

            $postsData = $response->json();
            $posts = $postsData['data']; // Array of posts

            if (
                $response->failed()
            ) {
                break;
            }

            $newPosts = 0;

            foreach ($posts as $post) {
                // Check for duplicate
                if (
                    Post::where('platform_post_id', $post['name'])->exists() // Skip duplicates
                ) {
                    continue;
                }

                $newPosts++;

                $tags = [];
                if ($post['subreddit']) {
                    $tags[] = $post['subreddit'];
                }
                if ($post['link_flair_text']) {
                    $tags[] = $post['link_flair_text'];
                }
                if ($post['url']) {
                    $tags[] = $post['url'];
                }

                // Create post
                Post::create([
                    'platform' => $this->platform,
                    'platform_post_id' => $post['name'],
                    'platform_link' => "https://www.reddit.com" . $post['permalink'],
                    'platform_reply_link' => null,
                    'username' => $post['author'],
                    'name' => null,
                    'title' => $post['title'],
                    'content' => $post['selftext'],
                    'tags' => json_encode($tags),
                    'status' => 'new',
                    'posted_at' => Carbon::createFromTimestampUTC($post['created_utc']),
                ]);
            }

            // Prepare next page
            $this->before = $posts[count($posts) - 1]['created_utc'];

            // Sleep to meet rate limiting
            sleep(5);
        }
    }
}
