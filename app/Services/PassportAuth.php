<?php

namespace App\Services;

use App\Services\Interfaces\PassportAuthInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;

class PassportAuth implements PassportAuthInterface
{
    public string $ACCESS_TOKEN_KEY = 'EGOV_ACCESS_TOKEN';
    public string $REFRESH_TOKEN_KEY = 'EGOV_REFRESH_TOKEN';

    public function __construct()
    {
        $token = $this->getAccessToken();
        if (!$token) {
            $this->askToken();
        }
    }

    /**
     * @return string | null
     */
    public function getAccessToken(): ?string
    {
        return Redis::get($this->ACCESS_TOKEN_KEY);
    }

    /**
     * @return string|null
     */

    public function getRefreshToken(): ?string
    {
        return Redis::get($this->REFRESH_TOKEN_KEY);
    }

    /**
     * @param string $token
     * @return void
     */
    public function setAccessToken(string $token): void
    {
        Redis::set($this->ACCESS_TOKEN_KEY, $token);
    }

    public function setRefreshToken(string $refreshToken): void {
        Redis::set($this->REFRESH_TOKEN_KEY, $refreshToken);
    }

    /**
     * @return void
     */
    public function askToken(): void
    {
        $url = 'https://iskm.egov.uz:9444/oauth2/token?grant_type=password&username='.config('egov.egov_username').'&password='.config('egov.egov_password');

        $response = Http::withHeaders([
            'Authorization' => "Basic ".base64_encode(config('egov.egov_client_id').":".config('egov.egov_client_secret')),
            "Content-Type" => "application/json",
            "Accept" => "application/json",
        ])->post($url);

        $this->setAccessToken($response->json()['access_token']);
        $this->setRefreshToken($response->json()['refresh_token']);
    }
}
