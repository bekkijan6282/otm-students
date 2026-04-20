<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;
use App\Models\User;

class OneIdAuthController extends Controller
{
    public function getOneIdUserAuth(Request $request) {
        $code = $request->code ?? null;
        if (!$code) {
            return response()->json([
                'msg' => 'code is required',
            ], JsonResponse::HTTP_BAD_REQUEST);
        }

        $url = 'https://sso.egov.uz/sso/oauth/Authorization.do?grant_type=one_authorization_code&client_id='.config('egov.client_id').'&client_secret='.config('egov.client_secret').'&code='.$code;

        $response = Http::withHeaders([
            "Content-Type" => "application/json",
            "Accept" => "application/json",
        ])->post($url);


        $token = $response->json();

        $user = $this->fetchOneIdUser($token['access_token']);

        $loginUser = User::where('pinfl', $user['pin'])->first();
        if (!$loginUser) {
            return response()->json([
                'msg' => 'user_not_found',
            ], 401);
        }

        $jwtToken = $loginUser->createToken('one_id');
        $jwtToken->oneIdToken = $token['access_token'];

        return response()->json([
            'data' => $jwtToken,
        ]);
    }

    private function fetchOneIdUser(string $token) {
        $url = 'https://sso.egov.uz/sso/oauth/Authorization.do?grant_type=one_access_token_identify&client_id='.config('egov.client_id').'&client_secret='.config('egov.client_secret').'&access_token='.$token;

        $response = Http::withHeaders([
            "Content-Type" => "application/json",
            "Accept" => "application/json",
        ])->post($url);

        return $response->json();
    }
}
