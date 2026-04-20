<?php

namespace App\Services\Interfaces;

use App\Http\Requests\UniversityRequest;
use App\Models\University;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface UniversityInterface
{
    public function getUniversities(Request $request): LengthAwarePaginator | Collection;

    public function getUniversityById(int $universityId): University;

    public function createUniversity(UniversityRequest $request): University;

    public function updateUniversity(UniversityRequest $request, int $universityId): University;

    public function deleteUniversity(int $universityId): bool;
}
