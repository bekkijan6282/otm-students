<?php

namespace App\Http\Controllers;

use App\Models\UniversityFaculty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UniversityFacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $faculties = UniversityFaculty::when($request->dean_office_id, function (Builder $query, string $dean_office_id) {
            $query->where('dean_office_id', $dean_office_id);
        })->with('deanOffice')->get();

        return response()->json([
            'data' => $faculties,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'dean_office_id' => 'required|integer|exists:universities,id',
            'faculty_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), JsonResponse::HTTP_BAD_REQUEST);
        }

        $validated = $validator->validated();

        $faculty = UniversityFaculty::create($validated);

        return response()->json([
            'data' => $faculty,
        ], JsonResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $faculty = UniversityFaculty::find($id);

        return response()->json(['data' => $faculty], JsonResponse::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'dean_office_id' => 'required|integer|exists:universities,id',
            'faculty_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), JsonResponse::HTTP_BAD_REQUEST);
        }

        $validated = $validator->validated();
        $faculty = UniversityFaculty::find($id);
        $faculty->update($validated);

        return response()->json(['data' => $faculty], JsonResponse::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $faculty = UniversityFaculty::find($id);

        $faculty->delete();

        return response()->json([
            'data' => [],
        ], JsonResponse::HTTP_NO_CONTENT);
    }
}
