<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Google\Client;
use Google\Service\Drive;

class GoogleDriveAuth extends Command
{
    protected $signature = 'google:auth';
    protected $description = 'Authorize Google Drive access';

    public function handle()
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google-credentials.json'));
        $client->addScope(Drive::DRIVE_FILE);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        $authUrl = $client->createAuthUrl();
        $this->info("Open this URL in your browser:\n{$authUrl}\n");

        $authCode = $this->ask('Enter the authorization code');

        $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);

        if (isset($accessToken['error'])) {
            $this->error('Error: ' . $accessToken['error']);
            return 1;
        }

        file_put_contents(
            storage_path('app/google-token.json'),
            json_encode($accessToken)
        );

        $this->info('Authentication successful! Token saved.');
        return 0;
    }
}
