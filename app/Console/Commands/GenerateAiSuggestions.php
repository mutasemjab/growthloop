<?php

namespace App\Console\Commands;

use App\Models\Business;
use App\Services\LoyaltyService;
use App\Services\OpenAIService;
use Illuminate\Console\Command;

class GenerateAiSuggestions extends Command
{
    protected $signature   = 'growthloop:suggestions {--business=}';
    protected $description = 'Generate weekly AI growth suggestions for all businesses';

    public function __construct(
        private OpenAIService  $openAIService,
        private LoyaltyService $loyaltyService
    ) {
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
        $this->info("Running AI suggestions for {$businesses->count()} business(es)...");

        foreach ($businesses as $business) {
            // Refresh segments first
            $this->loyaltyService->refreshSegments($business);

            $success = $this->openAIService->generateSuggestions($business);
            $status  = $success ? '<fg=green>✓</>' : '<fg=red>✗</>';
            $this->line("  {$status} [{$business->id}] {$business->name}");
        }

        $this->info('Done!');
        return Command::SUCCESS;
    }
}
