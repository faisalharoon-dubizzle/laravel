<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeleteInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'users:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Delete users who have been inactive for a long time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Finding inactive users...');
        
        // Logic goes here (e.g., User::where('last_login', '<', now()->subYear())->delete();)
        
        $this->info('Cleanup completed successfully!');
    }
}