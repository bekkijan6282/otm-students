<?php

namespace App\Http\Controllers;

use App\Http\Requests\UniversityRequest;
use App\Services\Interfaces\UniversityInterface;
use App\Services\UniversityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function __construct(private readonly UniversityInterface $universityService){}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->universityService->getUniversities($request),
        ], JsonResponse::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UniversityRequest $request): JsonResponse
    {
        $university = $this->universityService->createUniversity($request);

        return response()->json(['data' => $university], JsonResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $university = $this->universityService->getUniversityById($id);

        return response()->json(['data' => $university], JsonResponse::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UniversityRequest $request, string $id): JsonResponse
    {
        $university = $this->universityService->updateUniversity($request, $id);

        return response()->json(['data' => $university], JsonResponse::HTTP_OK);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        return response()->json(['data' => $this->universityService->deleteUniversity($id)], JsonResponse::HTTP_OK);
    }
}
