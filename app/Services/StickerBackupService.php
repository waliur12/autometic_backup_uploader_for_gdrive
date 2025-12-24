<?php

namespace App\Services;

use App\Models\BackupFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StickerBackupService
{
    private EncryptionService $encryption;
    private GoogleDriveOAuthService $drive;
    private string $tempDir;
    private string $baseUrl;

    public function __construct(
        EncryptionService $encryption,
        GoogleDriveOAuthService $drive
    ) {
        $this->encryption = $encryption;
        $this->drive = $drive;
        $this->tempDir = storage_path('app/backup_temp');
        $this->baseUrl = config('app.url'); // Your domain URL

        if (!is_dir($this->tempDir)) {
            mkdir($this->tempDir, 0755, true);
        }
    }

    /**
     * Populate backup queue from collection and stickers tables
     */
    public function populateBackupQueue(): array
    {
        $stats = [
            'cover_stickers' => 0,
            'cover_thumbs' => 0,
            'stickers' => 0,
            'sticker_thumbs' => 0,
            'skipped' => 0
        ];

        DB::beginTransaction();
        try {
            // Process collection cover stickers
            $collections = DB::table('collections')
                ->whereNotNull('cover_sticker')
                ->where('cover_sticker', '!=', '')
                ->get();

            foreach ($collections as $collection) {
                if ($this->queueStickerBackup(
                    BackupFile::SOURCE_COVER_STICKER,
                    $collection->id,
                    $collection->cover_sticker
                )) {
                    $stats['cover_stickers']++;
                } else {
                    $stats['skipped']++;
                }

                // Process cover thumb if exists
                if (!empty($collection->cover_sticker_thumb)) {
                    if ($this->queueStickerBackup(
                        BackupFile::SOURCE_COVER_THUMB,
                        $collection->id,
                        $collection->cover_sticker_thumb
                    )) {
                        $stats['cover_thumbs']++;
                    } else {
                        $stats['skipped']++;
                    }
                }
            }

            // Process individual stickers
            $stickers = DB::table('stickers')
                ->whereNotNull('url')
                ->where('url', '!=', '')
                ->get();

            foreach ($stickers as $sticker) {
                if ($this->queueStickerBackup(
                    BackupFile::SOURCE_STICKER,
                    $sticker->id,
                    $sticker->url
                )) {
                    $stats['stickers']++;
                } else {
                    $stats['skipped']++;
                }

                // Process thumb if exists
                if (!empty($sticker->thumb_url)) {
                    if ($this->queueStickerBackup(
                        BackupFile::SOURCE_STICKER_THUMB,
                        $sticker->id,
                        $sticker->thumb_url
                    )) {
                        $stats['sticker_thumbs']++;
                    } else {
                        $stats['skipped']++;
                    }
                }
            }

            DB::commit();
            return $stats;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to populate backup queue: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Queue a single sticker for backup
     */
    private function queueStickerBackup(string $sourceType, int $sourceId, string $path): bool
    {
        // Build full URL if path is relative
        $fullUrl = $this->buildFullUrl($path);

        // Skip if already backed up
        $exists = BackupFile::where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->where('original_url', $fullUrl)
            ->whereIn('status', [
                BackupFile::STATUS_UPLOADED,
                BackupFile::STATUS_VERIFIED
            ])
            ->exists();

        if ($exists) {
            return false;
        }

        // Extract relative path (remove domain if present)
        $relativePath = $this->extractRelativePath($path);
        $filename = basename($relativePath);

        BackupFile::updateOrCreate(
            [
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'original_url' => $fullUrl
            ],
            [
                'original_name' => $filename,
                'relative_path' => $relativePath,
                'filename' => $filename,
                'status' => BackupFile::STATUS_PENDING,
                'retry_count' => 0
            ]
        );

        return true;
    }

    /**
     * Build full URL from path
     */
    private function buildFullUrl(string $path): string
    {
        // If already a full URL, return as is
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        // Remove leading slash if present
        $path = ltrim($path, '/');

        // Build full URL
        return rtrim($this->baseUrl, '/') . '/' . $path;
    }

    /**
     * Extract relative path from URL or path
     * Input: "uploads/sticker/thumb/1643112733nMotS9rHpM.png"
     * Output: "uploads/sticker/thumb/1643112733nMotS9rHpM.png"
     */
    private function extractRelativePath(string $pathOrUrl): string
    {
        // If it's a URL, parse it
        if (filter_var($pathOrUrl, FILTER_VALIDATE_URL)) {
            $parsed = parse_url($pathOrUrl);
            $path = $parsed['path'] ?? '';
            // Remove leading slash
            $path = ltrim($path, '/');
        } else {
            $path = $pathOrUrl;
        }

        // Remove leading slash if present
        return ltrim($path, '/');
    }

    /**
     * Process a batch of pending backups
     */
    public function processBatch(int $batchSize = 500): array
    {
        $records = BackupFile::where('status', BackupFile::STATUS_PENDING)
            ->orWhere(function ($q) {
                $q->where('status', BackupFile::STATUS_FAILED)
                    ->where('retry_count', '<', 3);
            })
            ->orderBy('created_at')
            ->limit($batchSize)
            ->get();

        $stats = [
            'processed' => 0,
            'succeeded' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($records as $record) {
            $stats['processed']++;

            try {
                $this->processBackup($record);
                $stats['succeeded']++;
            } catch (\Exception $e) {
                $stats['failed']++;
                $stats['errors'][] = [
                    'id' => $record->id,
                    'url' => $record->original_url,
                    'error' => $e->getMessage()
                ];

                Log::error("Backup failed for record {$record->id}: " . $e->getMessage());
            }
        }

        return $stats;
    }

    /**
     * Process a single backup record (download -> encrypt -> upload)
     */
    public function processBackup(BackupFile $record): void
    {
        // Download
        $record->markAs(BackupFile::STATUS_DOWNLOADING);
        $localPath = $this->downloadFile($record);

        $fileSize = filesize($localPath);
        $checksum = hash_file('sha256', $localPath);

        $record->update([
            'file_size' => $fileSize,
            'checksum' => $checksum
        ]);
        $record->markAs(BackupFile::STATUS_DOWNLOADED);

        // Encrypt
        $record->markAs(BackupFile::STATUS_ENCRYPTING);
        $encryptedPath = $this->encryptFile($record, $localPath);
        $record->markAs(BackupFile::STATUS_ENCRYPTED);

        // Upload to Drive
        $record->markAs(BackupFile::STATUS_UPLOADING);
        $this->uploadToDrive($record, $encryptedPath);
        $record->markAs(BackupFile::STATUS_UPLOADED);

        // Cleanup temp files
        @unlink($localPath);
        @unlink($encryptedPath);

        // Verify (optional)
        $this->verifyBackup($record);
    }

    /**
     * Download file from URL
     */
    private function downloadFile(BackupFile $record): string
    {
        $tempFile = $this->tempDir . '/' . uniqid('dl_') . '_' . $record->filename;

        $context = stream_context_create([
            'http' => [
                'timeout' => 60,
                'user_agent' => 'Mozilla/5.0 (compatible; BackupBot/1.0)',
                'follow_location' => true
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ]);

        $source = @fopen($record->original_url, 'rb', false, $context);
        if (!$source) {
            throw new \Exception("Failed to open URL: {$record->original_url}");
        }

        $dest = fopen($tempFile, 'wb');
        if (!$dest) {
            fclose($source);
            throw new \Exception("Failed to create temp file: {$tempFile}");
        }

        stream_copy_to_stream($source, $dest);

        fclose($source);
        fclose($dest);

        if (!file_exists($tempFile) || filesize($tempFile) === 0) {
            @unlink($tempFile);
            throw new \Exception("Downloaded file is empty or doesn't exist");
        }

        return $tempFile;
    }

    /**
     * Encrypt downloaded file
     */
    private function encryptFile(BackupFile $record, string $sourcePath): string
    {
        $encryptedFilename = uniqid('enc_') . '.encrypted';
        $encryptedPath = $this->tempDir . '/' . $encryptedFilename;

        $iv = $this->encryption->encryptFile($sourcePath, $encryptedPath);

        $record->update([
            'encrypted_name' => $encryptedFilename,
            'encrypted_size' => filesize($encryptedPath),
            'size' => filesize($encryptedPath), // Also update size for backward compatibility
            'iv' => $iv
        ]);

        return $encryptedPath;
    }

    /**
     * Upload encrypted file to Google Drive
     */
    private function uploadToDrive(BackupFile $record, string $encryptedPath): void
    {
        // Create folder structure on Drive
        $folderPath = dirname($record->relative_path);
        $folderId = $this->createDriveFolderStructure($folderPath);

        // Upload file
        $uploadName = $record->filename . '.encrypted';
        $uploaded = $this->drive->uploadEncryptedFile($encryptedPath, $uploadName, $folderId);

        $record->update([
            'file_id' => $uploaded->id,
            'drive_folder_id' => $folderId
        ]);
    }

    /**
     * Create folder structure on Google Drive
     * Input: "uploads/sticker/thumb"
     * Creates: uploads -> sticker -> thumb
     */
    private function createDriveFolderStructure(string $path): string
    {
        static $folderCache = [];

        if (isset($folderCache[$path])) {
            return $folderCache[$path];
        }

        $parts = array_filter(explode('/', $path));
        $parentId = config('google.folder_id', 'root');

        foreach ($parts as $part) {
            $parentId = $this->drive->getOrCreateFolder($part, $parentId);
        }

        $folderCache[$path] = $parentId;
        return $parentId;
    }

    /**
     * Verify backup by downloading and checking checksum
     */
    private function verifyBackup(BackupFile $record): void
    {
        try {
            $tempEnc = $this->tempDir . '/' . uniqid('verify_enc_');
            $tempDec = $this->tempDir . '/' . uniqid('verify_dec_');

            // Download from Drive
            $this->drive->downloadFile($record->file_id, $tempEnc);

            // Decrypt
            $this->encryption->decryptFile($tempEnc, $tempDec, $record->iv);

            // Verify checksum
            $checksum = hash_file('sha256', $tempDec);

            if ($checksum !== $record->checksum) {
                throw new \Exception("Checksum mismatch! Expected: {$record->checksum}, Got: {$checksum}");
            }

            $record->markAs(BackupFile::STATUS_VERIFIED);

            @unlink($tempEnc);
            @unlink($tempDec);
        } catch (\Exception $e) {
            Log::error("Verification failed for record {$record->id}: " . $e->getMessage());
            // Don't fail the backup, just log it
        }
    }

    /**
     * Restore a single backup to original location
     */
    public function restoreBackup(BackupFile $record): void
    {
        // dd($record);
        if (
            $record->status !== BackupFile::STATUS_UPLOADED
            && $record->status !== BackupFile::STATUS_VERIFIED
        ) {
            throw new \Exception("Cannot restore backup with status: {$record->status}");
        }

        $record->markAs(BackupFile::STATUS_RESTORING);

        try {
            $tempEnc = $this->tempDir . '/' . uniqid('restore_enc_');
            $tempDec = $this->tempDir . '/' . uniqid('restore_dec_');

            // Download from Drive
            $this->drive->downloadFile($record->file_id, $tempEnc);

            // Decrypt
            $this->encryption->decryptFile($tempEnc, $tempDec, $record->iv);

            // Verify checksum
            $checksum = hash_file('sha256', $tempDec);
            if ($checksum !== $record->checksum) {
                throw new \Exception("Checksum mismatch during restore!");
            }

            // Restore to original location
            $targetPath = public_path($record->relative_path);
            $targetDir = dirname($targetPath);

            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            if (!copy($tempDec, $targetPath)) {
                throw new \Exception("Failed to copy file to: {$targetPath}");
            }

            $record->markAs(BackupFile::STATUS_RESTORED);

            @unlink($tempEnc);
            @unlink($tempDec);
        } catch (\Exception $e) {
            $record->markAs(BackupFile::STATUS_FAILED, [
                'error_message' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get backup statistics
     */
    public function getStats(): array
    {
        return [
            'total' => BackupFile::count(),
            'pending' => BackupFile::where('status', BackupFile::STATUS_PENDING)->count(),
            'downloading' => BackupFile::where('status', BackupFile::STATUS_DOWNLOADING)->count(),
            'encrypting' => BackupFile::where('status', BackupFile::STATUS_ENCRYPTING)->count(),
            'uploading' => BackupFile::where('status', BackupFile::STATUS_UPLOADING)->count(),
            'uploaded' => BackupFile::where('status', BackupFile::STATUS_UPLOADED)->count(),
            'verified' => BackupFile::where('status', BackupFile::STATUS_VERIFIED)->count(),
            'restored' => BackupFile::where('status', BackupFile::STATUS_RESTORED)->count(),
            'failed' => BackupFile::where('status', BackupFile::STATUS_FAILED)->count(),
        ];
    }
}
