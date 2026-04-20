<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Services\Interfaces\RoleInterface;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{

    public function __construct(protected RoleInterface $roleService){}
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $roles = $this->roleService->getRoles();

        return response()->json(['data' => $roles], JsonResponse::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $role = $this->roleService->createRole($request);

        return response()->json(['role' => $role], JsonResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role = $this->roleService->getRoleById($id);

        return response()->json(['role' => $role], JsonResponse::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $role = $this->roleService->updateRole($role, $request);

        return response()->json(['role' => $role], JsonResponse::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role = $this->roleService->deleteRole($role);

        return response()->json(['role' => $role], JsonResponse::HTTP_OK);
    }
}
