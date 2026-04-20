<?php

namespace App\Services;

use App\Http\Requests\ViloyatRequest;
use App\Models\Viloyat;
use App\Services\Interfaces\ViloyatInterface;
use Illuminate\Database\Eloquent\Collection;

class ViloyatService implements ViloyatInterface
{

    public function getViloyats(): Collection
    {
        return Viloyat::all();
    }

    public function getViloyatById(Viloyat $viloyat): Viloyat
    {
        return $viloyat;
    }

    public function createViloyat(ViloyatRequest $request): Viloyat
    {
        $validated = $request->validated();

        $viloyat = Viloyat::create($validated);

        return $viloyat;
    }

    public function updateViloyat(Viloyat $viloyat, ViloyatRequest $request): Viloyat
    {
        $validated = $request->validated();
        $viloyat->update($validated);

        return $viloyat;
    }

    public function deleteViloyat(Viloyat $viloyat): bool
    {
        return $viloyat->delete();
    }
}
