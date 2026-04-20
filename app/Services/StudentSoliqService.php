<?php

namespace App\Services;

use App\Services\Interfaces\IntegrationRequestInterface;
use App\Services\Interfaces\StudentSoliqInterface;

class StudentSoliqService implements StudentSoliqInterface
{

    public function __construct(private readonly IntegrationRequestInterface $integrationRequest) {}

    /**
     * @param string $pin
     * @return mixed
     */
    public function getSelfEmployedData(string $pin): array
    {
        return $this->integrationRequest->setUrl('https://apimgw.egov.uz:8243/gnk/service/selfemployed/v1')
            ->setHeaders([
                "Content-Type" => "application/json",
                "Accept" => "application/json",
            ])
            ->setData(['pinfl' => $pin])
            ->doPost();
    }

    /**
     * @param string $pin
     * @return mixed
     */
    public function getIndividualEntrepreneurData(string $pin): array
    {
        return $this->integrationRequest->setUrl('https://apimgw.egov.uz:8243/gnk/service/yatt/v1/enterprenuer-data')
            ->setHeaders([
                "Content-Type" => "application/json",
                "Accept" => "application/json",
            ])
            ->setData(["consent" => "yes","pinfl" => $pin, "purpose" => "test", "senderPin" => $pin, "transactionId" => 1])
            ->doPost();
    }
}
