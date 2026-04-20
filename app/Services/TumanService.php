<?php

namespace App\Services;

use App\Http\Requests\TumanRequest;
use App\Models\Tuman;
use App\Services\Interfaces\TumanInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;

class TumanService implements TumanInterface
{

    public function getTumans(Request $request): Collection
    {
        $region_id = $request->region_id ?? null;

        return Tuman::when($region_id, function (Builder $query, string $region_id) {
            $query->where('viloyat_id', $region_id);
        })->get();
    }

    public function getTumanById(Tuman $tuman): Tuman
    {
        return $tuman;
    }

    public function createTuman(TumanRequest $request): Tuman
    {
        $validated = $request->validated();

        $tuman = Tuman::create($validated);

        return $tuman;
    }

    public function updateTuman(TumanRequest $request, Tuman $tuman): Tuman
    {
        $validated = $request->validated();
        $tuman->update($validated);

        return $tuman;
    }

    public function deleteTuman(Tuman $tuman): bool
    {
        return $tuman->delete();
    }
}
