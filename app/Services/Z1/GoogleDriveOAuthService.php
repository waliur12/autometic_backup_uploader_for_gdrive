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

    public function __construct()
    {
        $this->client = new Client();

        $this->client->setClientId(config('google.client_id'));
        $this->client->setClientSecret(config('google.client_secret'));
        $this->client->setRedirectUri(config('google.redirect_uri'));
        $this->client->addScope('https://www.googleapis.com/auth/drive'); // broader while debugging; change to drive.file later
        $this->client->setAccessType('offline');

        $tokenData = GoogleToken::first();

        if (!$tokenData) {
            throw new \Exception('Google account not connected. Please authenticate first.');
        }

        // IMPORTANT: tokenData->access_token must contain the full JSON string from Google (not only token text)
        $token = json_decode($tokenData->access_token, true);

        if (!$token || !isset($token['access_token'])) {
            throw new \Exception('Invalid token format in DB. Ensure you saved the full token JSON from Google.');
        }

        $this->client->setAccessToken($token);

        // Refresh token if expired
        if ($this->client->isAccessTokenExpired()) {
            if (empty($token['refresh_token']) && !empty($tokenData->refresh_token)) {
                // fallback: some earlier code stored refresh_token separately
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

            // Save full token JSON back to DB so later loads work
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
     * Get or create a folder in Google Drive
     */
    public function getOrCreateFolder(string $folderName)
    {
        try {
            // Search for existing folder
            $response = $this->drive->files->listFiles([
                'q' => "mimeType='application/vnd.google-apps.folder' and name='{$folderName}' and trashed=false",
                'spaces' => 'drive',
                'fields' => 'files(id, name)',
            ]);

            $files = $response->getFiles();

            if (count($files) > 0) {
                // Folder exists, return its ID
                \Log::info('Using existing folder', ['folder_id' => $files[0]->id, 'name' => $folderName]);
                return $files[0]->id;
            }

            // Folder doesn't exist, create it
            $folderMetadata = new DriveFile([
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
            ]);

            $folder = $this->drive->files->create($folderMetadata, [
                'fields' => 'id, name'
            ]);

            \Log::info('Created new folder', ['folder_id' => $folder->id, 'name' => $folderName]);

            return $folder->id;
        } catch (\Exception $e) {
            \Log::error('Folder creation error: ' . $e->getMessage());
            throw new \Exception('Failed to get/create folder: ' . $e->getMessage());
        }
    }

    /**
     * Upload encrypted file to Google Drive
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

        // Use 'media' upload for bytes; if file is large you should switch to resumable implementation.
        $content = file_get_contents($encryptedPath);
        if ($content === false) {
            throw new \Exception("Failed to read encrypted file");
        }

        $response = $this->drive->files->create(
            $fileMetadata,
            [
                'data' => $content,
                'mimeType' => 'application/octet-stream',
                'uploadType' => 'media', // media will upload raw bytes and return the file
                'fields' => 'id,name,size,parents,webViewLink'
            ]
        );

        if (!$response || !isset($response->id)) {
            \Log::error('Drive upload returned empty response', ['resp' => $response]);
            throw new \Exception('Upload failed - no file id returned');
        }

        // Build useful return object/array for controller
        return (object)[
            'id' => $response->id,
            'name' => $response->name ?? $name,
            'size' => $response->size ?? $fileSize,
            'webViewLink' => $response->webViewLink ?? null,
            'parents' => $response->parents ?? [$folderId],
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
