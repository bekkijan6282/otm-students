<?php

namespace App\Services\Interfaces;

use App\Http\Requests\TumanRequest;
use App\Models\Tuman;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface TumanInterface
{
    public function getTumans(Request $request): Collection;

    public function getTumanById(Tuman $tuman): Tuman;

    public function createTuman(TumanRequest $request): Tuman;

    public function updateTuman(TumanRequest $request, Tuman $tuman): Tuman;

    public function deleteTuman(Tuman $tuman): bool;
}
