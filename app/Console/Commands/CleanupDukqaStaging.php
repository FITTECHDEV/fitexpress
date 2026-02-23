<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanupDukqaStaging extends Command
{
    protected $signature = 'dukqa:cleanup {--days=7 : Days to keep files}';
    protected $description = 'Cleanup old Dukqa staging files';

    public function handle()
    {
        $days = $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("Cleaning up staging files older than {$days} days...");

        $directories = Storage::disk('local')->directories('dukqa-staging');
        $deletedCount = 0;

        foreach ($directories as $dir) {
            try {
                $date = Carbon::parse(basename($dir));

                if ($date->lt($cutoffDate)) {
                    Storage::disk('local')->deleteDirectory($dir);
                    $deletedCount++;
                    $this->info("✓ Deleted: {$dir}");
                }
            } catch (\Exception $e) {
                $this->warn("× Skipped: {$dir} (invalid date format)");
                continue;
            }
        }

        $this->info("\nCleanup complete. Deleted {$deletedCount} directories.");

        return 0;
    }
}
