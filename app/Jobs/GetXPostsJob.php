<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GetXPostsJob implements ShouldQueue
{
    use Queueable;

    protected string $searchQuery;

    public function __construct(string $searchQuery = 'tmobile')
    {
        $this->searchQuery = $searchQuery;
    }

    /**
     * Execute the job.
     *
     * @throws ConnectionException
     */
    public function handle(): void
    {
        $params = [
            'query' => $this->searchQuery,
            'max_results' => 10,
            'tweet.fields' => 'created_at',
            'expansions' => 'author_id,geo.place_id',
            'place.fields' => 'full_name,geo',
            'user.fields' => 'name,username',
        ];

        if (session('x.next_token')) {
            $params['next_token'] = session('x.next_token');
        }

        $response = Http::withToken(config('custom.services.x.api_key'))
            ->get('https://api.x.com/2/tweets/search/recent', $params);

        if ($response->failed()) {
            Log::error('X API request failed', ['response' => $response->body()]);

            return;
        }

        $data = $response->json();
        $tweets = $data['data'] ?? [];
        $users = collect($data['includes']['users'] ?? [])->keyBy('id');
        $places = collect($data['includes']['places'] ?? [])->keyBy('id');

        foreach ($tweets as $tweet) {
            if (Post::where('platform_post_id', $tweet['id'])->exists()) {
                continue;
            }

            $user = $users->get($tweet['author_id']);
            $place = $places->get($tweet['geo']['place_id'] ?? null);

            $city = $state = $latitude = $longitude = null;

            if ($place) {
                if (!empty($place['full_name'])) {
                    $parts = explode(',', $place['full_name']);
                    $city = trim($parts[0] ?? '');
                    $state = trim($parts[1] ?? '');
                }

                if (!empty($place['geo']['bbox'])) {
                    $bbox = $place['geo']['bbox'];
                    $latitude = ($bbox[1] + $bbox[3]) / 2;
                    $longitude = ($bbox[0] + $bbox[2]) / 2;
                }
            }

            Post::create([
                'platform' => 'x',
                'platform_post_id' => $tweet['id'],
                'platform_link' => "https://x.com/i/status/{$tweet['id']}",
                'platform_reply_link' => "https://x.com/intent/tweet?in_reply_to={$tweet['id']}",
                'username' => $user['username'] ?? null,
                'name' => $user['name'] ?? null,
                'content' => $tweet['text'],
                'city' => $city,
                'state' => $state,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'status' => 'new',
                'posted_at' => $tweet['created_at'],
            ]);
        }

        Log::info('X API request completed', [
            'query' => $this->searchQuery,
            'tweets_saved' => count($tweets)
        ]);

        // If there's a next token, dispatch a new job in 15 minutes
        $nextToken = $data['meta']['next_token'] ?? null;

        if ($nextToken) {
            cache()->put('x.next_token', $nextToken);
        }
    }
}
