<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EncryptionService;
use App\Services\GoogleDriveService;
use App\Services\GoogleDriveOAuthService;

class GoogleDriveController extends Controller
{


    public function uploadForm()
    {
        return view('google-drive.upload');
    }

    public function backupFile(Request $req)
    {
        $req->validate([
            'file_path' => 'required',
            'file_name' => 'required',
            'folder_name' => 'nullable|string'
        ]);

        $path = $req->file_path;
        $name = $req->file_name;
        $folderName = $req->folder_name ?: 'Encrypted Backups';

        // if (!file_exists($path)) {
        //     return response()->json(['error' => 'File not found'], 404);
        // }

        // Ensure tmp folder exists
        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) mkdir($tmpDir, 0777, true);

        // encrypt file
        $encryptService = app(EncryptionService::class);
        $encryptedPath = $tmpDir . '/' . uniqid('enc_') . '.enc';

        try {
            // $iv = $encryptService->encryptFile($path, $encryptedPath);
            $resolvedPath = $this->resolveFilePath($path);
            $originalSize = filesize($resolvedPath);
            $iv = $encryptService->encryptFile($resolvedPath, $encryptedPath);
        } catch (\Exception $e) {
            \Log::error('Encryption failed: ' . $e->getMessage());
            return response()->json(['error' => 'Encryption failed: ' . $e->getMessage()], 500);
        }

        // upload
        try {
            $driveService = app(GoogleDriveOAuthService::class);
            // first get/create folder id by name
            $folderId = $driveService->getOrCreateFolder($folderName);
            $uploaded = $driveService->uploadEncryptedFile($encryptedPath, $name . '.encrypted', $folderId);
        } catch (\Exception $e) {
            \Log::error('Upload failed: ' . $e->getMessage());
            return response()->json(['error' => 'Upload failed: ' . $e->getMessage()], 500);
        }

        // Save DB record
        $record = \App\Models\BackupFile::create([
            'original_name' => $name,
            'encrypted_name' => basename($encryptedPath),
            'file_id' => $uploaded->id,
            'iv' => $iv,
            'size' => filesize($encryptedPath),
            'status' => 'uploaded',
        ]);

        // Optionally delete local encrypted file
        // @unlink($encryptedPath);
        if ($resolvedPath !== $path) {
            @unlink($resolvedPath); // cleanup downloaded URL file
        }

        // Return JSON for Blade
        return response()->json([
            'file_id' => $uploaded->id,
            'iv' => $iv,
            'original_name' => $name,
            'original_size' => $originalSize,
            'encrypted_size' => $uploaded->size ?? $originalSize,
            'folder_name' => $folderName,
            'verify_url' => $uploaded->webViewLink ?? null,
        ]);
    }

    private function resolveFilePath(string $path): string
    {
        // URL
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            $tmp = tempnam(sys_get_temp_dir(), 'src_');

            $stream = fopen($path, 'rb');
            if (!$stream) {
                throw new \Exception('Unable to read remote file');
            }

            $out = fopen($tmp, 'wb');
            stream_copy_to_stream($stream, $out);

            fclose($stream);
            fclose($out);

            return $tmp;
        }

        // Local path
        if (!file_exists($path)) {
            throw new \Exception('Local file not found');
        }

        return $path;
    }



    public function downloadDecrypted(Request $req)
    {
        $req->validate(['file_id' => 'required', 'iv' => 'required', 'filename' => 'nullable']);

        $fileId = $req->file_id;
        $iv = $req->iv;
        $filename = $req->filename ?? 'decrypted_file';

        $drive = app(GoogleDriveService::class);

        $tempEnc = tempnam(sys_get_temp_dir(), 'enc_');
        $tempDec = tempnam(sys_get_temp_dir(), 'dec_');

        $drive->downloadToPath($fileId, $tempEnc);

        $encryption = app(EncryptionService::class);
        $encryption->decryptFile($tempEnc, $tempDec, $iv);

        // cleanup encrypted temp
        @unlink($tempEnc);

        return response()->download($tempDec, $filename)->deleteFileAfterSend(true);
    }
}
