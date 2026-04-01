<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Google OAuth2 — implemented directly via curl.
 * Avoids the broken Google\Service\Oauth2 autoload issue
 * with google/apiclient-services on Windows.
 */
class GoogleAuth
{
    private const AUTH_URL  = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const USER_URL  = 'https://www.googleapis.com/oauth2/v3/userinfo';

    public function getAuthUrl(): string
    {
        $state = bin2hex(random_bytes(16));
        $_SESSION['oauth_state'] = $state;

        $params = http_build_query([
            'client_id'     => GOOGLE_CLIENT_ID,
            'redirect_uri'  => APP_URL . '/auth/google/callback',
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'access_type'   => 'online',
            'state'         => $state,
        ]);

        return self::AUTH_URL . '?' . $params;
    }

    public function handleCallback(string $code, string $state): ?array
    {
        // Verify CSRF state
        if (!hash_equals($_SESSION['oauth_state'] ?? '', $state)) {
            error_log('Google OAuth: state mismatch');
            return null;
        }
        unset($_SESSION['oauth_state']);

        // Exchange code for access token
        $token = $this->fetchToken($code);
        if (!$token || empty($token['access_token'])) {
            error_log('Google OAuth: token exchange failed - ' . json_encode($token));
            return null;
        }

        // Fetch user info
        $userInfo = $this->fetchUserInfo($token['access_token']);
        if (!$userInfo || empty($userInfo['email'])) {
            error_log('Google OAuth: userinfo fetch failed');
            return null;
        }

        return [
            'google_id' => $userInfo['sub'],
            'email'     => $userInfo['email'],
            'name'      => $userInfo['name'] ?? $userInfo['email'],
            'picture'   => $userInfo['picture'] ?? null,
        ];
    }

    private function fetchToken(string $code): ?array
    {
        $body = http_build_query([
            'code'          => $code,
            'client_id'     => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri'  => APP_URL . '/auth/google/callback',
            'grant_type'    => 'authorization_code',
        ]);

        return $this->curlPost(self::TOKEN_URL, $body);
    }

    private function fetchUserInfo(string $accessToken): ?array
    {
        $ch = curl_init(self::USER_URL);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_TIMEOUT        => 15,
        ];
        $caInfo = ini_get('curl.cainfo');
        if ($caInfo) $opts[CURLOPT_CAINFO] = $caInfo;
        curl_setopt_array($ch, $opts);
        $response = curl_exec($ch);
        $err      = curl_error($ch);

        if ($err) {
            error_log('Google OAuth userinfo curl error: ' . $err);
            return null;
        }

        return json_decode($response, true);
    }

    private function curlPost(string $url, string $body): ?array
    {
        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT        => 15,
        ];
        $caInfo = ini_get('curl.cainfo');
        if ($caInfo) $opts[CURLOPT_CAINFO] = $caInfo;
        curl_setopt_array($ch, $opts);
        $response = curl_exec($ch);
        $err      = curl_error($ch);

        if ($err) {
            error_log('Google OAuth curl error: ' . $err);
            return null;
        }

        return json_decode($response, true);
    }

    public static function isAdminEmail(string $email): bool
    {
        $adminEmails = array_map('trim', explode(',', ADMIN_EMAIL));
        return in_array(strtolower($email), array_map('strtolower', $adminEmails), true);
    }
}
