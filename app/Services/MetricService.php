<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class MetricsService
{
    /**
     * Event ya metric track karne ka method
     */
    public function track(string $eventName): string
    {
        // Real-world project mein yahan database entry ya Redis analytics record hoti hai
        Log::info("Metric Event Recorded: {$eventName}");

        return "Metric [{$eventName}] successfully tracked at " . now()->toDateTimeString();
    }
}