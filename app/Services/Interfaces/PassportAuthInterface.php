<?php

namespace App\Services\Interfaces;

interface PassportAuthInterface
{
    public function getAccessToken(): ?string;

    public function getRefreshToken(): ?string;

    public function setAccessToken(string $token): void;

    public function setRefreshToken(string $refreshToken): void;

    public function askToken(): void;
}
