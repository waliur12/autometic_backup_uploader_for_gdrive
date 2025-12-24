<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use App\Models\GoogleToken;

class GoogleDriveOAuthService
{
    private Drive $drive;
    private Client $client;
    private static array $folderCache = [];

    public function __construct()
    {
        $this->client = new Client();

        $this->client->setClientId(config('google.client_id'));
        $this->client->setClientSecret(config('google.client_secret'));
        $this->client->setRedirectUri(config('google.redirect_uri'));
        $this->client->addScope('https://www.googleapis.com/auth/drive');
        $this->client->setAccessType('offline');

        $tokenData = GoogleToken::first();

        if (!$tokenData) {
            throw new \Exception('Google account not connected. Please authenticate first.');
        }

        $token = json_decode($tokenData->access_token, true);

        if (!$token || !isset($token['access_token'])) {
            throw new \Exception('Invalid token format in DB. Ensure you saved the full token JSON from Google.');
        }

        $this->client->setAccessToken($token);

        // Refresh token if expired
        if ($this->client->isAccessTokenExpired()) {
            if (empty($token['refresh_token']) && !empty($tokenData->refresh_token)) {
                $token['refresh_token'] = $tokenData->refresh_token;
            }

            if (empty($token['refresh_token'])) {
                throw new \Exception('No refresh token available to refresh access token.');
            }

            $newToken = $this->client->fetchAccessTokenWithRefreshToken($token['refresh_token']);

            if (isset($newToken['error'])) {
                \Log::error('Google token refresh error: ' . json_encode($newToken));
                throw new \Exception('Failed to refresh token: ' . ($newToken['error_description'] ?? $newToken['error']));
            }

            $tokenData->update([
                'access_token' => json_encode($newToken),
                'refresh_token' => $newToken['refresh_token'] ?? ($token['refresh_token'] ?? $tokenData->refresh_token),
                'expires_in' => $newToken['expires_in'] ?? $tokenData->expires_in,
                'created_at' => now(),
            ]);

            $this->client->setAccessToken($newToken);
        }

        $this->drive = new Drive($this->client);
    }

    /**
     * Get or create a folder with optional parent (supports nested folders)
     */
    public function getOrCreateFolder(string $folderName, ?string $parentId = null)
    {
        $parentId = $parentId ?? config('google.folder_id', 'root');
        $cacheKey = $parentId . '::' . $folderName;

        // Check cache
        if (isset(self::$folderCache[$cacheKey])) {
            return self::$folderCache[$cacheKey];
        }

        try {
            // Search for existing folder
            $query = "mimeType='application/vnd.google-apps.folder' and name='{$folderName}' and '{$parentId}' in parents and trashed=false";

            $response = $this->drive->files->listFiles([
                'q' => $query,
                'spaces' => 'drive',
                'fields' => 'files(id, name)',
                'pageSize' => 1
            ]);

            $files = $response->getFiles();

            if (count($files) > 0) {
                self::$folderCache[$cacheKey] = $files[0]->id;
                \Log::info('Using existing folder', ['folder_id' => $files[0]->id, 'name' => $folderName, 'parent' => $parentId]);
                return $files[0]->id;
            }

            // Folder doesn't exist, create it
            $folderMetadata = new DriveFile([
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
                'parents' => [$parentId],
            ]);

            $folder = $this->drive->files->create($folderMetadata, [
                'fields' => 'id, name'
            ]);

            self::$folderCache[$cacheKey] = $folder->id;
            \Log::info('Created new folder', ['folder_id' => $folder->id, 'name' => $folderName, 'parent' => $parentId]);

            return $folder->id;
        } catch (\Exception $e) {
            \Log::error('Folder creation error: ' . $e->getMessage());
            throw new \Exception('Failed to get/create folder: ' . $e->getMessage());
        }
    }

    /**
     * Upload encrypted file to Google Drive with resumable upload for large files
     */
    public function uploadEncryptedFile(string $encryptedPath, string $name, ?string $folderId = null)
    {
        if (!file_exists($encryptedPath)) {
            throw new \Exception("Encrypted file not found: " . $encryptedPath);
        }

        $fileSize = filesize($encryptedPath);
        if ($fileSize === 0) {
            throw new \Exception("Encrypted file is empty");
        }

        // Ensure folder
        if ($folderId === null) {
            $folderId = $this->getOrCreateFolder('Encrypted Backups');
        }

        $fileMetadata = new DriveFile([
            'name' => $name,
            'parents' => [$folderId],
        ]);

        // Use resumable upload for files > 5MB
        if ($fileSize > 5 * 1024 * 1024) {
            return $this->resumableUpload($encryptedPath, $fileMetadata, $fileSize, $folderId);
        }

        // Simple upload for small files
        $content = file_get_contents($encryptedPath);
        if ($content === false) {
            throw new \Exception("Failed to read encrypted file");
        }

        try {
            $response = $this->drive->files->create(
                $fileMetadata,
                [
                    'data' => $content,
                    'mimeType' => 'application/octet-stream',
                    'uploadType' => 'media',
                    'fields' => 'id,name,size,parents,webViewLink'
                ]
            );

            if (!$response || !isset($response->id)) {
                \Log::error('Drive upload returned empty response', ['resp' => $response]);
                throw new \Exception('Upload failed - no file id returned');
            }

            return (object)[
                'id' => $response->id,
                'name' => $response->name ?? $name,
                'size' => $response->size ?? $fileSize,
                'webViewLink' => $response->webViewLink ?? null,
                'parents' => $response->parents ?? [$folderId],
                'folder_id' => $folderId,
            ];
        } catch (\Exception $e) {
            \Log::error('Upload failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Resumable upload for large files
     */
    private function resumableUpload(string $filePath, DriveFile $fileMetadata, int $fileSize, string $folderId)
    {
        $chunkSize = 1 * 1024 * 1024; // 1MB chunks

        $this->client->setDefer(true);

        $request = $this->drive->files->create($fileMetadata, [
            'mimeType' => 'application/octet-stream',
            'uploadType' => 'resumable',
            'fields' => 'id,name,size,parents,webViewLink'
        ]);

        $media = new \Google\Http\MediaFileUpload(
            $this->client,
            $request,
            'application/octet-stream',
            null,
            true,
            $chunkSize
        );

        $media->setFileSize($fileSize);

        $status = false;
        $handle = fopen($filePath, 'rb');

        try {
            while (!$status && !feof($handle)) {
                $chunk = fread($handle, $chunkSize);
                $status = $media->nextChunk($chunk);
            }
        } finally {
            fclose($handle);
            $this->client->setDefer(false);
        }

        if (!$status) {
            throw new \Exception('Resumable upload failed');
        }

        return (object)[
            'id' => $status->id,
            'name' => $status->name ?? $fileMetadata->name,
            'size' => $status->size ?? $fileSize,
            'webViewLink' => $status->webViewLink ?? null,
            'parents' => $status->parents ?? [$folderId],
            'folder_id' => $folderId,
        ];
    }

    /**
     * Download file from Google Drive
     */
    public function downloadFile($fileId, $savePath)
    {
        try {
            $response = $this->drive->files->get($fileId, ['alt' => 'media']);

            $body = $response->getBody();

            if (!$body) {
                throw new \Exception("Failed to get file content from Google Drive");
            }

            $out = fopen($savePath, 'wb');

            if (!$out) {
                throw new \Exception("Failed to create local file for download");
            }

            $bytesWritten = 0;
            while (!$body->eof()) {
                $chunk = $body->read(1024 * 1024); // 1MB chunks
                $written = fwrite($out, $chunk);
                if ($written === false) {
                    fclose($out);
                    throw new \Exception("Failed to write to local file");
                }
                $bytesWritten += $written;
            }

            fclose($out);

            if ($bytesWritten === 0) {
                throw new \Exception("Downloaded file is empty");
            }

            \Log::info('File downloaded from Google Drive', [
                'file_id' => $fileId,
                'bytes' => $bytesWritten
            ]);

            return $savePath;
        } catch (\Exception $e) {
            \Log::error('Google Drive download error: ' . $e->getMessage());
            throw new \Exception('Failed to download from Google Drive: ' . $e->getMessage());
        }
    }

    /**
     * List files in Google Drive
     */
    public function listFiles($pageSize = 10)
    {
        $response = $this->drive->files->listFiles([
            'pageSize' => $pageSize,
            'fields' => 'nextPageToken, files(id, name, size, mimeType, createdTime)',
        ]);

        return $response->getFiles();
    }

    /**
     * Delete file from Google Drive
     */
    public function deleteFile($fileId)
    {
        try {
            $this->drive->files->delete($fileId);
            \Log::info('File deleted from Google Drive', ['file_id' => $fileId]);
            return true;
        } catch (\Exception $e) {
            \Log::error('Google Drive delete error: ' . $e->getMessage());
            throw new \Exception('Failed to delete from Google Drive: ' . $e->getMessage());
        }
    }

    /**
     * Get Drive service instance
     */
    public function getDriveService()
    {
        return $this->drive;
    }
}
