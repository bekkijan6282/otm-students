<?php

namespace App\Services;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use App\Services\Interfaces\RoleInterface;
use Illuminate\Database\Eloquent\Collection;

class RoleService implements RoleInterface
{

    public function getRoles(): Collection
    {
        return Role::all();
    }

    public function getRoleById(int $id): ?Role
    {
        return Role::find($id);
    }

    public function createRole(RoleRequest $request): ?Role
    {
        $validated = $request->validated();

        return Role::create($validated);
    }

    public function updateRole(Role $role, RoleRequest $request): ?Role
    {
        $validated = $request->validated();
        $role->update($validated);

        return $role;
    }

    public function deleteRole(Role $role): bool
    {
        return $role->delete();
    }
}
