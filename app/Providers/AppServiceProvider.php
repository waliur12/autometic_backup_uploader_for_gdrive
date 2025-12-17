<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GoogleClient::class, function ($app) {
            $client = new GoogleClient();
            $client->setClientId(config('google.client_id'));
            $client->setClientSecret(config('google.client_secret'));
            $client->setRedirectUri(config('google.redirect_uri'));
            $client->setAccessType('offline');
            $client->addScope('https://www.googleapis.com/auth/drive.file');

            return $client;
        });

        $this->app->singleton(GoogleDrive::class, function ($app) {
            $client = $app->make(GoogleClient::class);
            // The GoogleDriveService class will set the token dynamically; this binding allows injecting Drive when token is set.
            return new GoogleDrive($client);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
