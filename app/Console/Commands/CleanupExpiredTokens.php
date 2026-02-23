<?php
// app/Console/Commands/CleanupExpiredTokens.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupExpiredTokens extends Command
{
    protected $signature = 'dukqa:cleanup-tokens {--hours=1 : Delete tokens older than X hours}';
    protected $description = 'Cleanup expired Dukqa integration tokens';

    public function handle()
    {
        $hours = $this->option('hours');
        $cutoff = now()->subHours($hours);

        $this->info("Cleaning up tokens older than {$hours} hour(s)...");

        $deleted = DB::table('API_Integration_tokens')
            ->where('expires_at', '<', $cutoff)
            ->delete();

        $this->info("✓ Cleaned up {$deleted} expired tokens");

        // Show current stats
        $total = DB::table('API_Integration_tokens')->count();
        $used = DB::table('API_Integration_tokens')->where('is_used', true)->count();
        $expired = DB::table('API_Integration_tokens')
            ->where('expires_at', '<', now())
            ->where('is_used', false)
            ->count();

        $this->line("");
        $this->info("Current token statistics:");
        $this->line("Total tokens: {$total}");
        $this->line("Used tokens: {$used}");
        $this->line("Expired unused: {$expired}");

        return 0;
    }
}
