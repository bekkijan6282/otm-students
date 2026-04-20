<?php

namespace App\Http\Controllers;

use App\Http\Requests\ViloyatRequest;
use App\Models\Viloyat;
use App\Services\ViloyatService;
use Illuminate\Http\Request;

class ViloyatController extends Controller
{
    public function __construct(private readonly ViloyatService $viloyatService){}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->viloyatService->getViloyats();

        return response()->json(['data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ViloyatRequest $request)
    {
        $this->viloyatService->createViloyat($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Viloyat $viloyat)
    {
        return response()->json(['data' => $this->viloyatService->getViloyatById($viloyat)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ViloyatRequest $request, Viloyat $viloyat)
    {
        return response()->json(['data' => $this->viloyatService->updateViloyat($viloyat, $request)]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Viloyat $viloyat)
    {
        return response()->json(['data' => $this->viloyatService->deleteViloyat($viloyat)]);
    }
}
