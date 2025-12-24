<?php

namespace App\Console\Commands;

use App\Models\BackupFile;
use App\Services\StickerBackupService;
use Illuminate\Console\Command;

class BackupRestoreCommand extends Command
{
    protected $signature = 'backup:restore
                          {--id= : Restore specific backup by ID}
                          {--batch=100 : Number of files to restore}
                          {--source-type= : Restore specific source type}
                          {--source-id= : Restore specific source ID}';

    protected $description = 'Restore backups from Google Drive';

    public function handle(StickerBackupService $backupService): int
    {
        // Build query
        $query = BackupFile::whereIn('status', [
            BackupFile::STATUS_UPLOADED,
            BackupFile::STATUS_VERIFIED
        ]);

        if ($id = $this->option('id')) {
            $query->where('id', $id);
        }

        if ($sourceType = $this->option('source-type')) {
            $query->where('source_type', $sourceType);
        }

        if ($sourceId = $this->option('source-id')) {
            $query->where('source_id', $sourceId);
        }

        $records = $query->limit((int) $this->option('batch'))->get();

        if ($records->isEmpty()) {
            $this->warn('No backups found matching criteria.');
            return Command::SUCCESS;
        }

        $this->info("Found {$records->count()} backup(s) to restore.");

        if (!$this->confirm('Do you want to proceed with restoration?', true)) {
            $this->info('Restoration cancelled.');
            return Command::SUCCESS;
        }

        $bar = $this->output->createProgressBar($records->count());
        $bar->start();

        $succeeded = 0;
        $failed = 0;
        $errors = [];

        foreach ($records as $record) {
            try {
                $backupService->restoreBackup($record);
                $succeeded++;
            } catch (\Exception $e) {
                $failed++;
                $errors[] = [
                    'id' => $record->id,
                    'path' => $record->relative_path,
                    'error' => $e->getMessage()
                ];
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("✓ Restoration completed!");
        $this->table(
            ['Result', 'Count'],
            [
                ['Succeeded', $succeeded],
                ['Failed', $failed],
            ]
        );

        if (!empty($errors)) {
            $this->newLine();
            $this->warn('Errors encountered:');
            foreach ($errors as $error) {
                $this->line("  • ID {$error['id']} ({$error['path']}): {$error['error']}");
            }
        }

        return Command::SUCCESS;
    }
}
