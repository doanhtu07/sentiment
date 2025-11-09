<?php

namespace App\Jobs;

use App\Models\Brand;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Random\RandomException;

class CalculateDailyMetricsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Brand $brand)
    {
        //
    }

    /**
     * Execute the job.
     *
     * @throws RandomException
     */
    public function handle(): void
    {
        Log::info("Calculating daily metrics for {$this->brand->name}...");

        $startDay = today();
        $endDay = today()->subDays(30);

        $day = $startDay;

        // TODO: Move this
        $averageSentiment = random_int(0, 80) / 10;

        while ($day > $endDay) {
            // Get sentiments on this day
            $todaySentiments = $this->brand
                ->posts()
                ->whereDate('posted_at', $day)
                ->get();

            $todayNegatives = $todaySentiments->where('sentiment', '<', -4)->count();
            $todayNeutrals = $todaySentiments->whereBetween('sentiment', [-4, 4])->count();
            $todayPositives = $todaySentiments->where('sentiment', '>', 4)->count();

            // $averageSentiment = $todaySentiments->avg('sentiment');

            $this->brand
                ->metrics()
                ->updateOrCreate([
                    'name' => 'sentiment:day:average',
                    'key' => $day->format('Y-m-d'),
                ], [
                    'value' => $averageSentiment,
                ]);

            $this->brand
                ->metrics()
                ->updateOrCreate([
                    'name' => 'sentiment:day:negatives',
                    'key' => $day->format('Y-m-d'),
                ], [
                    'value' => $todayNegatives,
                ]);
            $this->brand
                ->metrics()
                ->updateOrCreate([
                    'name' => 'sentiment:day:neutrals',
                    'key' => $day->format('Y-m-d'),
                ], [
                    'value' => $todayNeutrals,
                ]);
            $this->brand
                ->metrics()
                ->updateOrCreate([
                    'name' => 'sentiment:day:positives',
                    'key' => $day->format('Y-m-d'),
                ], [
                    'value' => $todayPositives,
                ]);

            $day = $day->subDay();

            // TODO: Move it
            $averageSentiment += random_int(-70, 60) / 10;

            if ($averageSentiment > 9.5) {
                $averageSentiment = 9.5;
            }
            if ($averageSentiment < -9.5) {
                $averageSentiment = -9.5;
            }
        }

        Log::info("Daily metrics for {$this->brand->name} calculated...");
    }
}
