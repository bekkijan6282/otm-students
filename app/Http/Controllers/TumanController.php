<?php

namespace App\Http\Controllers;

use App\Http\Requests\TumanRequest;
use App\Models\Tuman;
use App\Services\TumanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TumanController extends Controller
{
    public function __construct(private readonly TumanService $service){}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->service->getTumans($request),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TumanRequest $request): JsonResponse
    {
        $tuman = $this->service->createTuman($request);

        return response()->json([
            'data' => $tuman,
        ], JsonResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tuman $tuman): JsonResponse
    {
        return response()->json([
            'data' => $this->service->getTumanById($tuman),
        ], JsonResponse::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TumanRequest $request, Tuman $tuman): JsonResponse
    {
        $tuman = $this->service->updateTuman($request, $tuman);

        return response()->json([
            'data' => $tuman,
        ], JsonResponse::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tuman $tuman): JsonResponse
    {
        return response()->json([
            'data' => $this->service->deleteTuman($tuman),
        ], JsonResponse::HTTP_NO_CONTENT);
    }
}
