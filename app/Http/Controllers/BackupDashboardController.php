<?php

namespace App\Http\Controllers;

use App\Models\BackupFile;
use App\Services\StickerBackupService;
use App\Services\BackupLockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class BackupDashboardController extends Controller
{
    public function index(StickerBackupService $backupService)
    {
        $stats = $backupService->getStats();

        // Recent backups
        $recentBackups = BackupFile::orderBy('updated_at', 'desc')
            ->limit(20)
            ->get();

        // Failed backups that can be retried
        $retryableCount = BackupFile::where('status', BackupFile::STATUS_FAILED)
            ->where('retry_count', '<', 3)
            ->count();

        // Storage statistics
        $storageStats = DB::table('backup_files')
            ->selectRaw('
                SUM(file_size) as total_original_size,
                SUM(encrypted_size) as total_encrypted_size
            ')
            ->whereNotNull('file_size')
            ->first();

        return view('backup.dashboard', compact(
            'stats',
            'recentBackups',
            'retryableCount',
            'storageStats'
        ));
    }

    public function triggerQueue(Request $request)
    {
        try {
            Artisan::call('backup:queue');
            $output = Artisan::output();

            return response()->json([
                'success' => true,
                'message' => 'Backup queue populated successfully',
                'output' => $output
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to populate queue: ' . $e->getMessage()
            ], 500);
        }
    }

    public function triggerProcess(Request $request)
    {
        $batchSize = $request->input('batch_size', 500);

        try {
            Artisan::call('backup:process', [
                '--batch' => $batchSize
            ]);
            $output = Artisan::output();

            return response()->json([
                'success' => true,
                'message' => 'Backup process completed',
                'output' => $output
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process backups: ' . $e->getMessage()
            ], 500);
        }
    }

    public function retryFailed(Request $request)
    {
        try {
            $updated = BackupFile::where('status', BackupFile::STATUS_FAILED)
                ->where('retry_count', '<', 3)
                ->update([
                    'status' => BackupFile::STATUS_PENDING,
                    'error_message' => null
                ]);

            return response()->json([
                'success' => true,
                'message' => "Reset {$updated} failed backups to pending status"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retry: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request)
    {
        $query = BackupFile::query();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($sourceType = $request->input('source_type')) {
            $query->where('source_type', $sourceType);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('original_url', 'like', "%{$search}%")
                    ->orWhere('relative_path', 'like', "%{$search}%")
                    ->orWhere('filename', 'like', "%{$search}%");
            });
        }

        $backups = $query->orderBy('updated_at', 'desc')
            ->paginate(50);

        return view('backup.search', compact('backups'));
    }

    public function show($id)
    {
        $backup = BackupFile::findOrFail($id);
        return view('backup.show', compact('backup'));
    }

    public function restore($id, StickerBackupService $backupService)
    {
        try {
            $backup = BackupFile::findOrFail($id);
            $backupService->restoreBackup($backup);

            return response()->json([
                'success' => true,
                'message' => 'Backup restored successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Restore failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function apiStats(StickerBackupService $backupService)
    {
        $stats = $backupService->getStats();

        $storageStats = DB::table('backup_files')
            ->selectRaw('
                SUM(file_size) as total_original_size,
                SUM(encrypted_size) as total_encrypted_size,
                AVG(file_size) as avg_file_size
            ')
            ->whereNotNull('file_size')
            ->first();
        
        return response()->json([
            'status_counts' => $stats,
            'storage' => $storageStats,
            'timestamp' => now()->toIso8601String()
        ]);
    }
}
