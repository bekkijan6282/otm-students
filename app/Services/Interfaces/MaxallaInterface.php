<?php

namespace App\Services\Interfaces;

use App\Http\Requests\MaxallaRequest;
use App\Models\Maxalla;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface MaxallaInterface
{
    public function getMaxallas(Request $request): Collection;

    public function getMaxallaById(Maxalla $maxalla): Maxalla;

    public function createMaxalla(MaxallaRequest $request): Maxalla;

    public function updateMaxalla(MaxallaRequest $request, Maxalla $maxalla): Maxalla;

    public function deleteMaxalla(Maxalla $maxalla): bool;
}
