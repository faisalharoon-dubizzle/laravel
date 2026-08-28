<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3; // Total 3 attempts agar fail ho
    public int $timeout = 60; // 60 seconds max execution time

    public function __construct(public User $user) {}

    public function handle(): void
    {
        // Heavy Email Sending Logic
        // Mail::to($this->user)->send(new WelcomeMail());
    }

    // Job 3 baar fail hone par auto-execute hoga
    public function failed(\Throwable $exception): void
    {
        // Admin ko Alert bhejain ya Log entry karein
    }
}