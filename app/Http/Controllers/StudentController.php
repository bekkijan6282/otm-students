<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\StudentJobHistory;
use App\Models\University;
use App\Services\Interfaces\PassportDetailsInterface;
use App\Services\Interfaces\StudentDiplomaInterface;
use App\Services\Interfaces\StudentLabourInterface;
use App\Services\Interfaces\StudentSoliqInterface;
use App\Services\StudentService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(private readonly StudentService $studentService ) {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->studentService->getStudents($request),
        ], JsonResponse::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentRequest $request): JsonResponse
    {
        $pinfl = $request->pinfl ?? null;

        if (!$pinfl) {
            return response()->json(['msg' => 'pinfl is required'], JsonResponse::HTTP_BAD_REQUEST);
        }

//        $pinfl = '33005961000047';
//        $pinfl = '33112995320015';

        return response()->json([
            'data' => $this->studentService->createStudent($request),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        return response()->json([
            'data' => $this->studentService->getStudentById($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentRequest $request, string $id): JsonResponse
    {
        return response()->json([
            'data' => $this->studentService->updateStudent($request, $id),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        return response()->json([
            'data' => $this->studentService->deleteStudent($id),
        ], JsonResponse::HTTP_NO_CONTENT);
    }

    public function getPinflIntegrations(
        Request $request,
        PassportDetailsInterface $passportDetails,
        StudentDiplomaInterface $studentDiploma,
        StudentSoliqInterface $studentSoliq,
        StudentLabourInterface $studentLabour,
    )
    {
        $pinfl = $request->pinfl ?? null;
        if (!$pinfl) {
            return response()->json(['msg' => 'pinfl is required'], JsonResponse::HTTP_BAD_REQUEST);
        }
        $diploma = $studentDiploma->getDiplomaData($pinfl);
        $sed = $studentSoliq->getSelfEmployedData($pinfl);
        $ed = $studentLabour->getJobHistory($pinfl);
        $eed = $studentSoliq->getIndividualEntrepreneurData($pinfl);
        $is_self_employed = false;
        $is_entrepreneur = false;
        $is_employed = false;
        $seFlag = false;

        if (isset($sed[0])) {
            if ($sed[0]['data']['registration_date']) {
                $sDateExploded = explode('.', $sed[0]['data']['registration_date']);
                $regDate = Carbon::create($sDateExploded[2], $sDateExploded[1], $sDateExploded[0]);

                if(Carbon::today()->addYear()->isBefore($regDate)) {
                    $seFlag = true;
                }
            }
        }
        $is_self_employed = $seFlag;
        $edFlag = false;
        if (isset($ed[0]['result']['data'])) {
            if(count($ed[0]['result']['data']['experiences'])) {
                for($i=0; $i < count($ed[0]['result']['data']['experiences']); $i++) {
                    if ($ed[0]['result']['data']['experiences'][$i]['end_date'] === null) {
                        $edFlag = true;
                    }
                }
            }
        }

        $is_employed = $edFlag;

        if (isset($eed[0]['data'])) {
            $dateExploded = explode('.', $eed[0]['data']['suspensionDate']);
            if(Carbon::today()->addYear()->isBefore(Carbon::create($dateExploded[2], $dateExploded[1], $dateExploded[0]))) {
                $is_entrepreneur = true;
            }
        }

        $university = null;

        if ($diploma[0]) {
            $university = University::where('otm_code', $diploma[0][0]['institution_hemis_code'])->first();
        }

        return response()->json([
            'passport_data' => $passportDetails->getCitizenData($pinfl),
            'diploma' => $diploma,
            'self_employed' => $sed,
            'entrepreneur' => $eed,
            'employed' => $ed,
            'university' => $university,
            'is_self_employed' => $is_self_employed,
            'is_entrepreneur' => $is_entrepreneur,
            'is_employed' => $is_employed,
        ]);
    }
}
