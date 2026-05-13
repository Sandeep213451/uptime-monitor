<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MonitorWebsites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:monitor-websites';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch jobs to check the uptime of all registered websites';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $websites = \App\Models\Website::all();

        foreach ($websites as $website) {
            \App\Jobs\CheckWebsiteJob::dispatch($website);
        }

        $this->info("Dispatched uptime checks for {$websites->count()} websites.");
    }
}
