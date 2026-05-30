<?php

namespace App\Console\Commands;

use App\Models\Business;
use App\Services\GrowthEngineService;
use Illuminate\Console\Command;

class GenerateWeeklyGrowthPlans extends Command
{
    protected $signature   = 'growthloop:growth-plans {--business=}';
    protected $description = 'Generate weekly growth plans for all active businesses';

    public function __construct(private GrowthEngineService $engine)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $businessId = $this->option('business');

        $query = Business::where('is_active', true);
        if ($businessId) {
            $query->where('id', $businessId);
        }

        $businesses = $query->get();
        $this->info("Generating growth plans for {$businesses->count()} business(es)...");

        foreach ($businesses as $business) {
            $plan   = $this->engine->generate($business);
            $status = $plan ? '<fg=green>✓</>' : '<fg=red>✗</>';
            $this->line("  {$status} [{$business->id}] {$business->name}");
        }

        $this->info('Done!');
        return Command::SUCCESS;
    }
}
