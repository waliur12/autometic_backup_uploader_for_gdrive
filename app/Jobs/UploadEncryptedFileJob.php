<?php
namespace App\Jobs;

use App\Models\BackupFile;
use App\Services\GoogleDriveService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UploadEncryptedFileJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $backupFileId;
    public string $encryptedPath;
    public string $destName;
    public ?string $folderId;

    public function __construct(int $backupFileId, string $encryptedPath, string $destName, ?string $folderId = null)
    {
        $this->backupFileId = $backupFileId;
        $this->encryptedPath = $encryptedPath;
        $this->destName = $destName;
        $this->folderId = $folderId;
    }

    public function handle(GoogleDriveService $drive)
    {
        $backup = BackupFile::find($this->backupFileId);
        if (!$backup) return;

        try {
            $res = $drive->uploadEncryptedFile($this->encryptedPath, $this->destName, $this->folderId);
            $backup->update([
                'file_id' => $res->id ?? null,
                'status' => $res->id ? 'uploaded' : 'failed',
                'meta' => ['drive_response' => $res ? (array)$res : null]
            ]);
            // delete temp encrypted file
            @unlink($this->encryptedPath);
        } catch (\Exception $e) {
            $backup->update(['status' => 'failed']);
            Log::error("UploadEncryptedFileJob failed: " . $e->getMessage());
        }
    }
}