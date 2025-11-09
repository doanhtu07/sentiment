<?php

namespace App\Console\Commands;

use App\Jobs\CalculateDailyMetricsJob;
use App\Models\Brand;
use Illuminate\Console\Command;

class CalculateDailyMetricsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:metric:calculate:day';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate daily metrics';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $brands = Brand::all();
        
        foreach ($brands as $brand) {
            CalculateDailyMetricsJob::dispatch($brand);
        }
    }
}
