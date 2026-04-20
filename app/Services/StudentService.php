<?php

namespace App\Services;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use App\Services\Interfaces\StudentInterface;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentService implements StudentInterface
{

    /**
     * @return LengthAwarePaginator
     */
    public function getStudents(Request $request): LengthAwarePaginator
    {
        $pageSize = $request->pageSize ?? 15;

        return Student::filter($request)->with('viloyat', 'tuman', 'maxalla', 'university')->paginate($pageSize);
    }

    /**
     * @param string $id
     * @return Student
     */
    public function getStudentById(string $id): Student
    {
        return Student::find($id)->load('viloyat', 'tuman', 'maxalla', 'university', 'jobHistory');
    }

    /**
     * @param StudentRequest $request
     * @return Student
     */
    public function createStudent(StudentRequest $request): Student
    {
        $validated = $request->validated();
        $validated['author_id'] = auth()->id();

        return Student::create($validated);
    }

    /**
     * @param StudentRequest $request
     * @param string $id
     * @return Student
     */
    public function updateStudent(StudentRequest $request, string $id): Student
    {
        $validated = $request->validated();
        $student = $this->getStudentById($id);

        $student->update($validated);

        return $student;
    }

    /**
     * @param string $id
     * @return bool
     */
    public function deleteStudent(string $id): bool
    {
        $student = $this->getStudentById($id);

        return $student->delete();
    }
}
