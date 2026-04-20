<?php

namespace App\Services;

use App\Http\Requests\UniversityRequest;
use App\Models\University;
use App\Services\Interfaces\UniversityInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class UniversityService implements UniversityInterface
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function getUniversities(Request $request): LengthAwarePaginator | Collection
    {
        $pageSize = $request->pageSize ?? 15;
        $all = $request->all ?? null;
        $res = University::when($request->viloyat_id, function(Builder $query, string $university_id) {
            $query->where('viloyat_id', $university_id);
        })->with('viloyat', 'tuman');

        return $all ? $res->get() : $res->paginate($pageSize);
    }

    /**
     * @param int $universityId
     * @return University
     */
    public function getUniversityById(int $universityId): University
    {
        return University::find($universityId);
    }

    /**
     * @param UniversityRequest $request
     * @return University
     */
    public function createUniversity(UniversityRequest $request): University
    {
        $validated = $request->validated();

        return University::create($validated);
    }

    /**
     * @param UniversityRequest $request
     * @param int $universityId
     * @return University
     */
    public function updateUniversity(UniversityRequest $request, int $universityId): University
    {
        $university = University::find($universityId);
        $validated = $request->validated();
        $university->update($validated);

        return $university;
    }

    /**
     * @param int $universityId
     * @return bool
     */
    public function deleteUniversity(int $universityId): bool
    {
        $university = University::find($universityId);

        return $university->delete();
    }
}
