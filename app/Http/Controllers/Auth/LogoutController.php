<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LogoutController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        auth()->user()->tokens()->delete();
        $oneIdToken = $request->oneIdToken ?? null;
        if ($oneIdToken) {
            $url = 'https://sso.egov.uz/sso/oauth/Authorization.do?grant_type=one_log_out&client_id='.config('egov.client_id').'&scope=myportal&client_secret='.config('egov.client_secret').'&access_token='.$oneIdToken;

            $response = Http::withHeaders([
                "Content-Type" => "application/json",
                "Accept" => "application/json",
            ])->post($url);
        }
        return response()->json([], 204);
    }
}
