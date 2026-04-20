<?php

namespace App\Http\Controllers;

use App\Jobs\StudentIntegrationJob;
use App\Models\Student;
use App\Services\Interfaces\StudentDiplomaInterface;
use App\Services\Interfaces\StudentLabourInterface;
use App\Services\Interfaces\StudentSoliqInterface;
use Illuminate\Http\Request;

class TestsController extends Controller
{
    public function testJobHistory(StudentLabourInterface $studentLabour, StudentSoliqInterface $studentSoliq, StudentDiplomaInterface $studentDiploma) {
        $pin = '33005961000047';
        $data = $studentLabour->getJobHistory($pin)[0]['result']['data']['experiences'];
        $selfEmployed = $studentSoliq->getSelfEmployedData($pin);
        $individualData = $studentSoliq->getIndividualEntrepreneurData($pin);
        $diploma = $studentDiploma->getDiplomaData($pin);

        return response()->json([
            'data' => array_filter($data, function($item) {
                return $item['end_date'] == null;
            }),
            'selfEmployed' => $selfEmployed,
            'individualData' => $individualData,
            'diploma' => $diploma,
        ]);
    }

    public function startStudentJob() {
        Student::chunk(500, function($students) {
            foreach ($students as $student) {
                StudentIntegrationJob::dispatch($student->id);
            }
        });

        return response()->json(['data' => 'success']);
    }
}
