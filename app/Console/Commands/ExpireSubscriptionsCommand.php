<?php

namespace App\Console\Commands;

use App\Services\SubscriptionService;
use Illuminate\Console\Command;

class ExpireSubscriptionsCommand extends Command
{
    protected $signature = 'subscriptions:expire';
    protected $description = 'Mark past-due doctor subscriptions and trials as expired';

    public function handle(SubscriptionService $service): int
    {
        $count = $service->syncExpiredSubscriptions();
        $this->info("Expired {$count} subscription(s).");

        return self::SUCCESS;
    }
}
