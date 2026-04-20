<?php

namespace App\Services\Interfaces;

interface StudentDiplomaInterface
{
    public function getDiplomaData(string $pinfl): array;
}
