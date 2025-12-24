<?php

namespace App\Console\Commands;

use App\Services\StickerBackupService;
use App\Models\BackupFile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackupStatsCommand extends Command
{
    protected $signature = 'backup:stats
                          {--detailed : Show detailed breakdown}';

    protected $description = 'Display backup statistics';

    public function handle(StickerBackupService $backupService): int
    {
        $this->info('=== Backup Statistics ===');
        $this->newLine();

        // Overall stats
        $stats = $backupService->getStats();
        $this->table(
            ['Status', 'Count', 'Percentage'],
            collect($stats)->map(function ($count, $status) use ($stats) {
                $total = $stats['total'];
                $percentage = $total > 0 ? round(($count / $total) * 100, 2) : 0;
                return [ucfirst($status), number_format($count), $percentage . '%'];
            })->toArray()
        );

        // Size statistics
        $this->newLine();
        $this->info('Storage Statistics:');

        $sizeStats = DB::table('backup_files')
            ->selectRaw('
                SUM(file_size) as total_original_size,
                SUM(encrypted_size) as total_encrypted_size,
                AVG(file_size) as avg_file_size,
                MAX(file_size) as max_file_size,
                MIN(file_size) as min_file_size
            ')
            ->whereNotNull('file_size')
            ->first();

        if ($sizeStats) {
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Total Original Size', $this->formatBytes($sizeStats->total_original_size)],
                    ['Total Encrypted Size', $this->formatBytes($sizeStats->total_encrypted_size)],
                    ['Average File Size', $this->formatBytes($sizeStats->avg_file_size)],
                    ['Largest File', $this->formatBytes($sizeStats->max_file_size)],
                    ['Smallest File', $this->formatBytes($sizeStats->min_file_size)],
                ]
            );
        }

        if ($this->option('detailed')) {
            $this->newLine();
            $this->info('Source Type Breakdown:');

            $sourceStats = DB::table('backup_files')
                ->select('source_type', 'status', DB::raw('COUNT(*) as count'))
                ->groupBy('source_type', 'status')
                ->get()
                ->groupBy('source_type');

            foreach ($sourceStats as $sourceType => $statuses) {
                $this->newLine();
                $this->line("  <fg=cyan>{$sourceType}</>");
                $this->table(
                    ['Status', 'Count'],
                    $statuses->map(fn($s) => [ucfirst($s->status), $s->count])->toArray()
                );
            }

            // Failed backups with retry count
            $this->newLine();
            $this->info('Failed Backups:');

            $failedStats = DB::table('backup_files')
                ->select('retry_count', DB::raw('COUNT(*) as count'))
                ->where('status', BackupFile::STATUS_FAILED)
                ->groupBy('retry_count')
                ->orderBy('retry_count')
                ->get();

            if ($failedStats->isNotEmpty()) {
                $this->table(
                    ['Retry Count', 'Failed Backups'],
                    $failedStats->map(fn($s) => [$s->retry_count, $s->count])->toArray()
                );
            } else {
                $this->line('  No failed backups');
            }
        }

        // Recent activity
        $this->newLine();
        $this->info('Recent Activity (Last 24h):');

        $recentStats = DB::table('backup_files')
            ->where('updated_at', '>=', now()->subDay())
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as uploaded,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as failed
            ', [BackupFile::STATUS_UPLOADED, BackupFile::STATUS_FAILED])
            ->first();

        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Updated', $recentStats->total],
                ['Uploaded', $recentStats->uploaded],
                ['Failed', $recentStats->failed],
            ]
        );

        return Command::SUCCESS;
    }

    private function formatBytes($bytes): string
    {
        if ($bytes === null) return 'N/A';

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
