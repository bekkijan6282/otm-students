<?php

namespace App\Services;

use App\Models\Student;
use App\Services\Interfaces\PassportAuthInterface;
use App\Services\Interfaces\PassportDetailsInterface;
use Illuminate\Support\Facades\Http;

class PassportDetails implements PassportDetailsInterface
{
    public function __construct(protected PassportAuthInterface $authService) {}

    /**
     * @param string $birthDate
     * @param string $pinfl
     * @return array | null
     */
    public function getCitizenData(string $pinfl): ?array
    {
        $student = Student::where('pinfl', $pinfl)->first();

        $date = "$pinfl[3]$pinfl[4]-$pinfl[1]$pinfl[2]";

        if (in_array($pinfl[0], [3,4])) {
            $date = "19$pinfl[5]$pinfl[6]-".$date;
        } else if (in_array($pinfl[0], [5,6])) {
            $date = "20$pinfl[5]$pinfl[6]-".$date;
        }

        if ($student) {
            return null;
        }

        $res = $this->requestPassportData($date, $pinfl);
        if ($res[1] === 401) {
            $this->authService->askToken();

            $res = $this->requestPassportData($date, $pinfl);
        }

        $activePassport = null;

        foreach($res[0]['data'][0]['documents'] as $document) {
            if ($document['status'] === 2 && $document['type'] !== 'IDMS_RECV_IP_DOCUMENTS') {
                $activePassport = $document;
            }
        }

        if (!$activePassport) {
            $activePassport = $res[0]['data'][0]['documents'][0];
        }

        return [
            "data" => $res[0],
            "status" => $res[1],
            "active_passport" => $activePassport,
        ];
    }

    public function requestPassportData(string $birthDate, string $pinfl): array
    {
        $bodyData = [
            "transaction_id" => 1,
            "is_consent" => "Y",
            "langId" => 3,
            "birth_date" => $birthDate,
            "pinpp" => $pinfl,
            "is_photo" => "Y",
            "Sender" => "M"
        ];

        $response = Http::withHeaders([
            'Authorization' => "Bearer ".$this->authService->getAccessToken(),
            "Content-Type" => "application/json",
            "Accept" => "application/json",
        ])->post("https://apimgw.egov.uz:8243/gcp/docrest/v1", $bodyData);

        return [$response->json(), $response->status()];
    }
}
