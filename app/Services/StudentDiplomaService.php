<?php

namespace App\Services;

use App\Models\Student;
use App\Services\Interfaces\IntegrationRequestInterface;
use App\Services\Interfaces\PassportAuthInterface;
use App\Services\Interfaces\StudentDiplomaInterface;
use Illuminate\Support\Facades\Http;

class StudentDiplomaService implements StudentDiplomaInterface
{

    public function __construct(private readonly IntegrationRequestInterface $integrationRequest) {}

    /**
     * @param string $pinfl
     * @return array|null
     */
    public function getDiplomaData(string $pinfl): array
    {
        return $this->integrationRequest->setUrl("https://apimgw.egov.uz:8243/minvuz/services/diploma/v2")
            ->setHeaders([
                "Content-Type" => "application/json",
                "Accept" => "application/json",
            ])
            ->setData(['pinfl' => $pinfl])
            ->doPost();
    }

}
