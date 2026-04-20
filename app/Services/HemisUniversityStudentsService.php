<?php

namespace App\Services;

use App\Services\Interfaces\HemisUniversityStudentsInterface;
use App\Services\Interfaces\IntegrationRequestInterface;

class HemisUniversityStudentsService implements HemisUniversityStudentsInterface
{
    public function __construct(protected readonly IntegrationRequestInterface $integrationRequest) {}

    /**
     * @param string $universityCode
     * @param string $courseCode
     * @return array
     */
    public function getHemisUniversityStudents(string $universityCode, string $courseCode): array
    {
        return $this->integrationRequest->setUrl('https://apimgw.egov.uz:8243/minvuz/university/andcourse/v1')
            ->setHeaders([
                "Content-Type" => "application/json",
                "Accept" => "application/json",
            ])
            ->setParams([
                'universityCode' => $universityCode,
                'courseCode' => $courseCode,
            ])
            ->doGet();
    }
}
