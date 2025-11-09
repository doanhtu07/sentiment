<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;

class TailLogCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tail {filters?} {highlights?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tail the log';

    public array $filters = [];
    public array $highlights = [];

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->parseInput();

        $this->track(config('logging.channels.single.path'));
    }

    public function parseInput(): static
    {
        // Parse filters
        $filters = $this->argument('filters');

        if ($filters && $filters !== '?') {
            $this->filters = explode('/', $filters);
        }

        // Parse highlights
        $highlights = $this->argument('highlights');

        $this->highlights = explode('/', $highlights);

        return $this;
    }

    public function track(string $filepath): void
    {
        $lastPosition = filesize($filepath);

        while (true) {
            // Sleep for a short period to prevent a high CPU load
            usleep(200000); // 0.2 seconds

            // Clear the file status cache to get the latest file size
            clearstatcache(false, $filepath);

            // Get the current file size
            $length = filesize($filepath);

            // Check if the file was reset or truncated
            if ($length < $lastPosition) {
                $lastPosition = $length;

                continue;
            }

            if ($length > $lastPosition) {
                $file = fopen($filepath, 'rb');

                if ($file === false) {
                    die("Error opening file.\n");
                }

                fseek($file, $lastPosition);

                // Read and print the new content
                while (! feof($file)) {
                    $buffer = fread($file, 4096);

                    $this->process($buffer);

                    flush(); // Ensure output is sent immediately
                }

                // Save the new file position
                $lastPosition = ftell($file);
                fclose($file);
            }
        }
    }

    public function process(string $buffer): void
    {
        $lines = preg_split("/\r\n|\n|\r/", $buffer);

        foreach ($lines as $line) {
            if (empty(mb_trim($line))) {
                continue;
            }

            if ($this->filters && ! str($line)->contains($this->filters, true)) {
                continue;
            }

            $this->displayLine($line);
        }
    }

    public function displayLine(string $line): void
    {
        // If not single-line log, just display
        if (mb_substr($line, 0, 1) !== '[') {
            $this->line($line);

            return;
        }

        // Get components of log line
        preg_match('/\[(.*?)] (.*?)\.(.*?): (.*?)$/', $line, $matches);

        [, $time, $environment, $level, $content] = $matches;

        // Parse time
        $centralTime = Carbon::createFromFormat('Y-m-d H:i:s', $time)->tz('America/Chicago');
        $formattedTime = $centralTime->format('H:i:s');

        // Format level
        $shortLevel = mb_substr($level, 0, 4);
        $formattedLevel = match($level) {
            'EMERGENCY', 'ALERT', 'CRITICAL', 'ERROR' => "<fg=red>{$shortLevel}</>",
            'WARNING', 'NOTICE' => "<fg=yellow>{$shortLevel}</>",
            'INFO', 'DEBUG' => "<fg=blue>{$shortLevel}</>"
        };

        // Highlight filters
        foreach ($this->filters as $filter) {
            $content = str($content)->replaceMatches("/{$filter}/i", function (array $matches) {
                return "<fg=red>{$matches[0]}</>";
            });
        }

        // Highlight content
        foreach ($this->highlights as $highlight) {
            // Skip if it's a filter term
            if (str($highlight)->contains($this->filters, true)) {
                continue;
            }

            $content = str($content)->replaceMatches("/{$highlight}/i", function (array $matches) {
                return "<fg=yellow>{$matches[0]}</>";
            });
        }

        $this->line("<fg=green>{$formattedTime}</> <fg=blue>{$formattedLevel}</> $content");
    }
}
