<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GetHackerNewsPostsJob implements ShouldQueue
{
    use Queueable;

    protected string $searchQuery;
    protected int $page;

    public function __construct(string $searchQuery = 't-mobile', int $page = 0)
    {
        $this->searchQuery = $searchQuery;
        $this->page = $page;
    }

    /**
     * Execute the job.
     * @throws ConnectionException
     */
    public function handle(): void
    {
        $url = 'https://hn.algolia.com/api/v1/search_by_date';

        $params = [
            'query' => $this->searchQuery,
            'tags' => 'comment',
            'hitsPerPage' => 100,
            'page' => $this->page,
        ];

        Log::info('Hacker News API Request', ['params' => $params, 'page' => $this->page]);

        $response = Http::timeout(30)
            ->get($url, $params);

        if ($response->failed()) {
            Log::error('Hacker News API request failed', [
                'status' => $response->status(),
                'url' => $url,
                'response' => $response->body(),
            ]);
            return;
        }

        $data = $response->json();
        $comments = $data['hits'] ?? [];

        Log::info('Hacker News API Response', [
            'comments_found' => count($comments),
            'page' => $this->page,
            'total_pages' => $data['nbPages'] ?? 0
        ]);

        $savedCount = 0;

        foreach ($comments as $comment) {
            // Validate the post contains the brand's name
            // t-mobile, tmobile, "t mobile"
            if (! str($comment['comment_text'])->contains(['t-mobile', 'tmobile', ' t mobile'], true)) {
                continue;
            }

            if (empty($comment['objectID'])) {
                Log::warning('HN comment missing objectID', ['comment' => $comment]);

                continue;
            }

            if (Post::where('platform_post_id', $comment['objectID'])->exists()) {
                continue;
            }

            try {
                Post::create([
                    'platform' => 'hacker_news',
                    'platform_post_id' => $comment['objectID'],
                    'platform_link' => $comment['story_url'] ?? null,
                    'platform_reply_link' => null,
                    'username' => $comment['author'] ?? null,
                    'name' => $comment['author'] ?? null,
                    'content' => $comment['comment_text'],
                    'city' => null,
                    'state' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'sentiment' => 0,
                    'status' => 'new',
                    'posted_at' => $comment['created_at'] ?? null,
                ]);
                
                $savedCount++;

            } catch (\Throwable $e) {
                Log::error('Failed to save Hacker News comment', [
                    'objectID' => $comment['objectID'],
                    'error' => $e->getMessage(),
                ]);
            }
        }

        Log::info('Hacker News API request completed', [
            'query' => $this->searchQuery,
            'comments_found' => count($comments),
            'comments_saved' => $savedCount,
            'page' => $this->page
        ]);

        // Dispatch next page job using dispatch() method from Queueable trait
        if (isset($data['nbPages']) && $this->page < ($data['nbPages'] - 1)) {
            $nextPage = $this->page + 1;
            
            GetHackerNewsPostsJob::dispatch($this->searchQuery, $nextPage)
                ->delay(now()->addSeconds(2));
            
            Log::info('Dispatched next page job', [
                'current_page' => $this->page,
                'next_page' => $nextPage,
                'total_pages' => $data['nbPages']
            ]);
        } else {
            Log::info('All pages completed', [
                'total_pages' => $data['nbPages'] ?? 0
            ]);
        }
    }
}
