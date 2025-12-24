<?php

namespace App\Console\Commands;

use App\Services\BackupLockService;
use App\Services\StickerBackupService;
use Illuminate\Console\Command;

class BackupProcessCommand extends Command
{
    protected $signature = 'backup:process
                          {--batch=500 : Number of files to process per batch}
                          {--no-lock : Skip lock checking (dangerous)}';

    protected $description = 'Process pending backups (download, encrypt, upload)';

    public function handle(
        StickerBackupService $backupService,
        BackupLockService $lockService
    ): int {
        $lockName = 'sticker_backup_process';

        // Acquire lock
        if (!$this->option('no-lock')) {
            if ($lockService->isLocked($lockName)) {
                $this->warn('Another backup process is already running. Exiting.');
                return Command::SUCCESS;
            }

            if (!$lockService->acquire($lockName)) {
                $this->error('Failed to acquire backup lock. Another process may be running.');
                return Command::FAILURE;
            }
        }

        try {
            $batchSize = (int) $this->option('batch');
            $this->info("Processing backup batch (size: {$batchSize})...");

            $startTime = microtime(true);
            $stats = $backupService->processBatch($batchSize);
            $duration = round(microtime(true) - $startTime, 2);

            $this->newLine();
            $this->info("✓ Batch processing completed in {$duration}s");

            $this->table(
                ['Metric', 'Count'],
                [
                    ['Processed', $stats['processed']],
                    ['Succeeded', $stats['succeeded']],
                    ['Failed', $stats['failed']],
                ]
            );

            if (!empty($stats['errors'])) {
                $this->newLine();
                $this->warn('Errors encountered:');
                foreach (array_slice($stats['errors'], 0, 10) as $error) {
                    $this->line("  • ID {$error['id']}: {$error['error']}");
                }

                if (count($stats['errors']) > 10) {
                    $remaining = count($stats['errors']) - 10;
                    $this->line("  ... and {$remaining} more errors");
                }
            }

            // Show overall stats
            $this->newLine();
            $this->info('Overall Backup Status:');
            $overallStats = $backupService->getStats();
            $this->table(
                ['Status', 'Count'],
                collect($overallStats)->map(fn($count, $status) => [ucfirst($status), $count])->toArray()
            );

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Backup process failed: ' . $e->getMessage());
            return Command::FAILURE;
        } finally {
            if (!$this->option('no-lock')) {
                $lockService->release($lockName);
            }
        }
    }
}
