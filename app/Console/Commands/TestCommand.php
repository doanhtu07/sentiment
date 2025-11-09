<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @throws ConnectionException
     */
    public function handle()
    {
        $response = Http::withHeader('x-goog-api-key', config('custom.services.gemini.api_key'))
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent', [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => 'Analyze the sentiment about T-Mobile in the text given below and rate from -10 to 10, where -10 is the most negative, 0 is neutral, and 10 is the most positive. Just return the sentiment value.\nI just got a free plan from T-Mobile',
                            ],
                        ],
                    ],
                ],
            ]);

        dd($response->json('candidates.0.content.parts.0.text'));
    }
}
