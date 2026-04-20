<?php

namespace App\Services;

use App\Services\Interfaces\IntegrationRequestInterface;
use App\Services\Interfaces\StudentLabourInterface;

class StudentLabourService implements StudentLabourInterface
{

    public function __construct(protected readonly IntegrationRequestInterface $integrationRequest) {}
    /**
     * @return array
     */
    public function getJobHistory(string $pinfl): array
    {
        return $this->integrationRequest->setUrl('https://apimgw.egov.uz:8243/labour/service/citizenhistory/v1')
            ->setHeaders([
                "Content-Type" => "application/json",
                "Accept" => "application/json",
            ])
            ->setData(['pin' => $pinfl])
            ->doPost();
    }
}
