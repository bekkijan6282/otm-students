<?php

namespace App\Services\Interfaces;

interface StudentSoliqInterface
{
    public function getSelfEmployedData(string $pin): array;

    public function getIndividualEntrepreneurData(string $pin): array;
}
