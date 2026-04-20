<?php

namespace App\Services\Interfaces;

interface PassportDetailsInterface
{
    public function getCitizenData(string $pinfl): ?array;

    public function requestPassportData(string $birthDate, string $pinfl): array;
}
