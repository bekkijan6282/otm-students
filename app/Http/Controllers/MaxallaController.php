<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaxallaRequest;
use App\Models\Maxalla;
use App\Services\MaxallaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaxallaController extends Controller
{
    public function __construct(private readonly MaxallaService $maxallaService) {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->maxallaService->getMaxallas($request),
        ], JsonResponse::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MaxallaRequest $request): JsonResponse
    {
        $maxalla = $this->maxallaService->createMaxalla($request);

        return response()->json([
            'data' => $maxalla,
        ], JsonResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Maxalla $maxalla)
    {
        return response()->json(['data' => $this->maxallaService->getMaxallaById($maxalla)], JsonResponse::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MaxallaRequest $request, Maxalla $maxalla)
    {
        $maxalla = $this->maxallaService->updateMaxalla($request, $maxalla);

        return response()->json(['data' => $maxalla], JsonResponse::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Maxalla $maxalla): JsonResponse
    {
        $this->maxallaService->deleteMaxalla($maxalla);

        return response()->json([
            'data' => []
        ], JsonResponse::HTTP_NO_CONTENT);
    }
}
