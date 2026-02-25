<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AIChatLog;
use Carbon\Carbon;

class PruneAIChatLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:prune-logs {--days=7 : The number of days of logs to keep}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prune old AI chat logs to keep the database lean.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $cutoff = Carbon::now()->subDays($days);

        $count = AIChatLog::where('created_at', '<', $cutoff)->count();

        if ($count === 0) {
            $this->info("No old logs to prune.");
            return;
        }

        AIChatLog::where('created_at', '<', $cutoff)->delete();

        $this->info("Successfully pruned $count AI chat logs older than $days days.");
    }
}
