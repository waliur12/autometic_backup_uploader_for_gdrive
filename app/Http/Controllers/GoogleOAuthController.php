<?php

namespace App\Http\Controllers;

use Google\Client as GoogleClient;
use Illuminate\Http\Request;
use App\Models\GoogleToken;

class GoogleOAuthController extends Controller
{
    private function client()
    {
        $client = new GoogleClient();
        $client->setClientId(config('google.client_id'));
        $client->setClientSecret(config('google.client_secret'));
        $client->setRedirectUri(config('google.redirect_uri'));
        $client->addScope('https://www.googleapis.com/auth/drive.file');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        return $client;
    }

    public function redirectToGoogle()
    {
        return redirect($this->client()->createAuthUrl());
    }

    public function handleGoogleCallback(Request $request)
    {
        $client = $this->client();

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        if (isset($token['error'])) {
            return redirect()
                ->route('backup.dashboard') // CHANGED: Use backup dashboard instead
                ->with('error', 'Google token error: ' . ($token['error_description'] ?? $token['error']));
        }

        // Save token JSON
        GoogleToken::truncate();
        GoogleToken::create([
            'access_token' => json_encode($token, JSON_UNESCAPED_SLASHES),
            'refresh_token' => $token['refresh_token'] ?? null,
            'expires_in' => $token['expires_in'] ?? null,
            'created_at' => now(),
        ]);

        return redirect()
            ->route('backup.dashboard') // CHANGED: Redirect to backup dashboard
            ->with('success', 'Google Drive connected successfully!');
    }
}
