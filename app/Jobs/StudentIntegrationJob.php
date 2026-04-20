<?php

namespace App\Jobs;

use App\Models\Student;
use App\Models\StudentJobHistory;
use App\Models\University;
use App\Services\Interfaces\StudentDiplomaInterface;
use App\Services\Interfaces\StudentLabourInterface;
use App\Services\Interfaces\StudentSoliqInterface;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class StudentIntegrationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $studentId;

    /**
     * Create a new job instance.
     */
    public function __construct(
        int $studentId
    )
    {
        $this->studentId = $studentId;
    }

    /**
     * Execute the job.
     */
    public function handle(StudentLabourInterface $studentLabour,
                           StudentSoliqInterface $studentSoliq,
                           StudentDiplomaInterface $studentDiploma): void
    {
        $row = Student::find($this->studentId);
        if ($row) {
            $diplomaData = $studentDiploma->getDiplomaData($row->pinfl);
            $labourData = $studentLabour->getJobHistory($row->pinfl)[0];
            if (isset($labourData['result'])) {
                $labourData = $labourData['result']['data'];
            }
            $selfEmployedData = $studentSoliq->getSelfEmployedData($row->pinfl);
            $entrepreneurData = $studentSoliq->getIndividualEntrepreneurData($row->pinfl);

            if (isset($labourData['experiences'])) {
                $labourData = $labourData['experiences'];
                $labourFilteredData = array_filter($labourData, function($item) {
                    return $item['end_date'] == null;
                });
                $row->is_employer = count($labourFilteredData) > 0;
            } else {
                $row->is_employer = false;
            }

            $row->is_self_employed = isset($selfEmployedData[0]['success']) && !($selfEmployedData[0]['success'] === false) && $this->checkForSelfEmployed($selfEmployedData);
            $row->is_entrepreneur = isset($entrepreneurData[0]['success']) && !($entrepreneurData[0]['success'] === false) && $this->checkForIndividual($entrepreneurData);
            if (isset($diplomaData[0][0])) {
                $univer = University::where('otm_code', $diplomaData[0][0]['institution_hemis_code'])->first();

                if ($univer) {
                    $row->university_id = $univer->id;
                    $row->f_name = $diplomaData[0][0]['f_name'];
                    $row->l_name = $diplomaData[0][0]['l_name'];
                    $row->m_name = $diplomaData[0][0]['m_name'];
                    $row->degree_name = $diplomaData[0][0]['degree_name'];
                    $row->edu_form_name = $diplomaData[0][0]['edu_form_name'];
                    $row->diploma_given_date = $diplomaData[0][0]['diploma_given_date'];
                    $row->otm_nomi = $diplomaData[0][0]['institution_name'];
                }
            }

            $row->save();

            StudentJobHistory::create([
                'student_id' => $this->studentId,
                'self_employed_data' => json_encode($selfEmployedData),
                'entrepreneur_data' => json_encode($entrepreneurData),
                'employed_data' => json_encode($labourData),
                'diplom_data' => isset($diplomaData[0][0]) ? json_encode($diplomaData[0]) : null,
            ]);

        }
    }

    private function checkForSelfEmployed($selfEmployedData) {
        $returnFlag = false;
        foreach ($selfEmployedData as $selfEmployed) {
            if (isset($selfEmployed['data'])) {
                if ($selfEmployed['data']['registration_date']) {
                    $dateExploded = explode('.', $selfEmployed['data']['registration_date']);
                    $newDate = Carbon::create($dateExploded[2], $dateExploded[1], $dateExploded[0]);

                    $returnFlag = Carbon::today()->isBefore($newDate->addYear());
                    if ($returnFlag)
                        break;
                }
            }
        }

        return $returnFlag;
    }

    private function checkForIndividual($entrepreneurData) {
        foreach($entrepreneurData as $datum) {
            if (isset($datum['end_date'])) {
                if ($datum['end_date'] === null) {
                    return true;
                }
            }
        }
        return false;
    }
}
