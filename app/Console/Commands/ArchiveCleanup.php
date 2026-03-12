<?php

namespace App\Console\Commands;

use App\Models\ArchivedUser;
use App\Models\ArchivedInfrastructureItem;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ArchiveCleanup extends Command
{
    protected $signature = 'archive:cleanup';
    protected $description = 'Permanently delete archived records where retention period has expired';

    public function handle(): int
    {
        $this->info('Starting archive cleanup...');

        // Delete expired archived users
        $expiredUsers = ArchivedUser::where('retention_expires_at', '<=', Carbon::now())->get();
        foreach ($expiredUsers as $user) {
            $this->info("Deleting archived user {$user->name} (ID: {$user->id})");
            $user->forceDelete();
        }
        $this->info("Deleted {$expiredUsers->count()} expired archived user records");

        // Delete expired archived infrastructure items
        $expiredItems = ArchivedInfrastructureItem::where('retention_expires_at', '<=', Carbon::now())->get();
        foreach ($expiredItems as $item) {
            $this->info("Deleting archived infrastructure {$item->name} (ID: {$item->id})");
            $item->forceDelete();
        }
        $this->info("Deleted {$expiredItems->count()} expired archived infrastructure records");

        // Clean up soft-deleted evidence items (older than 2 years)
        \App\Models\EvidenceItem::onlyTrashed()
            ->where('deleted_at', '<=', Carbon::now()->subYears(2))
            ->forceDelete();
        $this->info('Cleaned up expired evidence items');

        $this->info('Archive cleanup completed successfully');
        return Command::SUCCESS;
    }
}
