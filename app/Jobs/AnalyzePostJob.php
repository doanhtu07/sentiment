<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalyzePostJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Post $post)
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
        $content = $this->post->content;

        if ($this->post->title) {
            $content = $this->post->title . '. ' . $content;
        }

        $response = Http::withHeader('x-goog-api-key', config('custom.services.gemini.api_key'))
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent', [
                'contents' => [
                    [
                        'parts' => [
                            'text' => "Analyze the sentiment about T-Mobile in the text given below and rate from -10 to 10, where -10 is the most negative, 0 is neutral, and 10 is the most positive. Just return the sentiment value.\\n{$content}",
                        ],
                    ],
                ],
            ]);

        if ($response->failed()) {
            $this->post->update([
                'status' => 'failed',
            ]);

            Log::error($response->body());

            return;
        }

        $sentiment = $response->json('candidates.0.content.parts.0.text');

        if ($sentiment === null) {
            $this->post->update([
                'status' => 'failed',
            ]);

            return;
        }

        if (! is_numeric($sentiment)) {
            $this->post->update([
                'status' => 'failed',
            ]);

            return;
        }

        $this->post->update([
            'sentiment' => $sentiment,
            'status' => 'analyzed',
        ]);

        Log::info("Post #{$this->post->id} analyzed");

        sleep(4);
    }
}
