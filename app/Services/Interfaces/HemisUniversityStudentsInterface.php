<?php

namespace App\Services\Interfaces;

interface HemisUniversityStudentsInterface
{
    public function getHemisUniversityStudents(string $universityCode, string $course): array;
}
