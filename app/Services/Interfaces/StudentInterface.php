<?php

namespace App\Services\Interfaces;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface StudentInterface
{
    public function getStudents(Request $request): LengthAwarePaginator;

    public function getStudentById(string $id): Student;

    public function createStudent(StudentRequest $request): Student;

    public function updateStudent(StudentRequest $request, string $id): Student;

    public function deleteStudent(string $id): bool;
}
