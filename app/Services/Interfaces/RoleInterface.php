<?php
namespace App\Services\Interfaces;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

interface RoleInterface {
    public function getRoles(): Collection;

    public function getRoleById(int $id): ?Role;

    public function createRole(RoleRequest $request): ?Role;

    public function updateRole(Role $role, RoleRequest $request): ?Role;

    public function deleteRole(Role $role): bool;
}
