<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GetRedditPostsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Reddit API can only see posts back within the last couple of days (around 5 days when tested)
     */
    private string $platform = 'reddit';
    private string $requestUrl = 'https://www.reddit.com/search.json';

    private string $query = 'tmobile';
    private string $type = 'posts';
    private string $sort = 'new';

    private int $limit = 100;
    private string|null $lastPostId = null;

    private int $queryCount = 0;
    private int|null $maxQueryCount = null;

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
                'type' => $this->type,
                'sort' => $this->sort,
                'limit' => $this->limit,
            ];

            if ($this->lastPostId !== null) {
                $requestParams['after'] = $this->lastPostId;
            }

            Log::info('Calling Reddit API...');

            $response = Http::get($this->requestUrl, $requestParams);

            $postsData = $response->json();
            $posts = $postsData['data']['children']; // Array of posts
            $after = $postsData['data']['after']; // Anchor post id for next page - Useful for checking if there are more pages

            if ($response->failed()) {
                break;
            }


            $newPosts = 0;

            foreach ($posts as $post) {
                // Validate the post contains the brand's name
                // t-mobile, tmobile, "t mobile"
                if (! str($post['data']['selftext'])->contains(['t-mobile', 'tmobile', ' t mobile'], true)) {
                    // Log::notice('Skipped: ' . str($post['data']['selftext'])->lower()->toString());

                    continue;
                }

                // Check for duplicate
                if (Post::where('platform_post_id', $post['data']['name'])->exists()) {
                    continue;
                }

                $newPosts++;

                $tags = [];
                if ($post['data']['subreddit']) {
                    $tags[] = $post['data']['subreddit'];
                }
                if ($post['data']['link_flair_text']) {
                    $tags[] = $post['data']['link_flair_text'];
                }
                if ($post['data']['url']) {
                    $tags[] = $post['data']['url'];
                }

                // Create post
                Post::create([
                    'platform' => $this->platform,
                    'platform_post_id' => $post['data']['name'],
                    'platform_link' => "https://www.reddit.com" . $post['data']['permalink'],
                    'platform_reply_link' => null,
                    'username' => $post['data']['author'],
                    'name' => null,
                    'title' => $post['data']['title'],
                    'content' => $post['data']['selftext'],
                    'tags' => $tags,
                    'status' => 'new',
                    'posted_at' => Carbon::createFromTimestampUTC($post['data']['created_utc']),
                ]);
            }

            // Prepare next page
            $this->lastPostId = $after;

            // Get rate limit headers
            $remaining = $response->header('x-ratelimit-remaining');
            $reset = $response->header('x-ratelimit-reset'); // seconds until limit resets
            
            // Calculate sleep time per request
            if ($remaining > 0) {
                // Spread the remaining requests evenly over the reset window
                $sleepSeconds = ceil($reset / $remaining);
            } else {
                // No remaining requests, wait until reset
                $sleepSeconds = $reset;
            }

            // Break if we reached the last page
            if ($this->lastPostId === null) {
                break;
            }

            // Sleep to meet rate limiting
            sleep($sleepSeconds);
        }
    }
}
