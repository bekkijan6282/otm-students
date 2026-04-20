<?php

namespace App\Services;

use App\Http\Requests\MaxallaRequest;
use App\Models\Maxalla;
use App\Services\Interfaces\MaxallaInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;

class MaxallaService implements MaxallaInterface
{

    /**
     * @return Collection
     */
    public function getMaxallas(Request $request): Collection
    {
        $tuman_id = $request->tuman_id ?? null;

        return Maxalla::when($tuman_id, function (Builder $query) use ($tuman_id) {
            $query->where('tuman_id', $tuman_id);
        })->get();
    }

    /**
     * @param Maxalla $maxalla
     * @return Maxalla
     */
    public function getMaxallaById(Maxalla $maxalla): Maxalla
    {
        return $maxalla;
    }

    /**
     * @param MaxallaRequest $request
     * @return Maxalla
     */
    public function createMaxalla(MaxallaRequest $request): Maxalla
    {
        $validated = $request->validated();

        $maxalla = Maxalla::create($validated);

        return $maxalla;
    }

    /**
     * @param MaxallaRequest $request
     * @param Maxalla $maxalla
     * @return Maxalla
     */
    public function updateMaxalla(MaxallaRequest $request, Maxalla $maxalla): Maxalla
    {
        $validated = $request->validated();

        $maxalla->update($validated);

        return $maxalla;
    }

    /**
     * @param Maxalla $maxalla
     * @return bool
     */
    public function deleteMaxalla(Maxalla $maxalla): bool
    {
        return $maxalla->delete();
    }
}
