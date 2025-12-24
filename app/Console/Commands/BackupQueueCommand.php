<?php

namespace App\Console\Commands;

use App\Services\StickerBackupService;
use Illuminate\Console\Command;

class BackupQueueCommand extends Command
{
    protected $signature = 'backup:queue
                          {--force : Force re-queue all stickers}';

    protected $description = 'Populate backup queue from collection and stickers tables';

    public function handle(StickerBackupService $backupService): int
    {
        $this->info('Populating backup queue...');

        try {
            $stats = $backupService->populateBackupQueue();

            $this->info('✓ Backup queue populated successfully!');
            $this->table(
                ['Type', 'Count'],
                [
                    ['Cover Stickers', $stats['cover_stickers']],
                    ['Cover Thumbs', $stats['cover_thumbs']],
                    ['Stickers', $stats['stickers']],
                    ['Sticker Thumbs', $stats['sticker_thumbs']],
                    ['Skipped (already backed up)', $stats['skipped']],
                    ['Total Queued', array_sum($stats) - $stats['skipped']],
                ]
            );

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to populate queue: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
