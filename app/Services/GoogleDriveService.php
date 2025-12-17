<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use App\Models\GoogleToken;

class GoogleDriveService
{
    private Client $client;
    private Drive $drive;
    private array $token;

    public function __construct()
    {
        $this->client = new Client();

        $this->client->setClientId(config('google.client_id'));
        $this->client->setClientSecret(config('google.client_secret'));
        $this->client->setRedirectUri(config('google.redirect_uri'));
        $this->client->addScope('https://www.googleapis.com/auth/drive.file');
        $this->client->setAccessType('offline');

        // Load token from DB
        $this->loadToken();
    }

  private function loadToken()
{
    $record = GoogleToken::first();

    if (!$record || empty($record->access_token)) {
        throw new \Exception("Google account not connected. Authenticate again.");
    }

    $token = json_decode($record->access_token, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new \Exception(
            "Invalid token JSON stored in DB: " . json_last_error_msg()
        );
    }

    // Inject refresh_token if missing (important)
    if (!isset($token['refresh_token']) && $record->refresh_token) {
        $token['refresh_token'] = $record->refresh_token;
    }

    $this->client->setAccessToken($token);

    // Refresh if expired
    if ($this->client->isAccessTokenExpired()) {

        if (!$record->refresh_token && !isset($token['refresh_token'])) {
            throw new \Exception("Refresh token missing. Re-authenticate Google account.");
        }

        $new = $this->client->fetchAccessTokenWithRefreshToken(
            $token['refresh_token'] ?? $record->refresh_token
        );

        if (!isset($new['access_token'])) {
            throw new \Exception("Unable to refresh Google token. Re-authenticate.");
        }

        $updated = array_merge($token, $new);

        $record->update([
            'access_token' => json_encode($updated, JSON_UNESCAPED_SLASHES),
            'expires_in' => $updated['expires_in'] ?? null,
        ]);

        $this->client->setAccessToken($updated);
    }

    $this->drive = new Drive($this->client);
}



    // -----------------------------
    // UPLOAD ENCRYPTED FILE
    // -----------------------------
    public function uploadEncryptedFile(string $path, string $name, string $folderId = 'root')
    {
        $fileMetadata = new Drive\DriveFile([
            'name' => $name,
            'parents' => [$folderId],
        ]);

        return $this->drive->files->create($fileMetadata, [
            'data' => file_get_contents($path),
            'mimeType' => 'application/octet-stream',
            'uploadType' => 'multipart',
        ]);
    }

    // -----------------------------
    // DOWNLOAD ENCRYPTED FILE
    // -----------------------------
    public function downloadToPath(string $fileId, string $savePath)
    {
        // Ensure token is loaded + refreshed
        $this->loadToken();

        $response = $this->drive->files->get($fileId, [
            'alt' => 'media'
        ]);

        $body = $response->getBody();

        $out = fopen($savePath, 'wb');

        while (!$body->eof()) {
            fwrite($out, $body->read(1024 * 1024)); // 1MB chunks
        }

        fclose($out);

        return $savePath;
    }
}