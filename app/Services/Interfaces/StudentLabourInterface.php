<?php

namespace App\Services\Interfaces;

interface StudentLabourInterface
{
    public function getJobHistory(string $pinfl): array;
}
