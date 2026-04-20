<?php

namespace App\Services\Interfaces;

use App\Http\Requests\ViloyatRequest;
use App\Models\Viloyat;
use Illuminate\Database\Eloquent\Collection;

interface ViloyatInterface
{
    public function getViloyats(): Collection;

    public function getViloyatById(Viloyat $viloyat): Viloyat;

    public function createViloyat(ViloyatRequest $request): Viloyat;

    public function updateViloyat(Viloyat $viloyat, ViloyatRequest $request): Viloyat;

    public function deleteViloyat(Viloyat $viloyat): bool;
}
