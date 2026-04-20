<?php

namespace App\Services;

use App\Http\Requests\UserPostRequest;
use App\Http\Requests\UserPutRequest;
use App\Models\User;
use App\Models\UserRole;
use App\Services\Interfaces\UserInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService implements UserInterface
{

    /**
     * @return Collection
     */
    public function getUsers(Request $request): LengthAwarePaginator
    {
        $pageSize = $request->pageSize ?? 15;
        $search = $request->search ?? '';
        $tumanId = $request->tuman_id ?? '';
        $viloyatId = $request->viloyat_id ?? '';
        $maxallaId = $request->maxalla_id ?? '';

        return User::when($tumanId, function ($query) use ($tumanId) {
            $query->where('tuman_id', $tumanId);
        })->when($viloyatId, function ($query) use ($viloyatId) {
            $query->where('viloyat_id', $viloyatId);
        })->when($maxallaId, function ($query) use ($maxallaId) {
            $query->where('maxalla_id', $maxallaId);
        })
        ->when(auth()->user()->tuman_id, function (Builder $query, string $tumanId) {
            $query->where('tuman_id', $tumanId);
        })->when(auth()->user()->viloyat_id, function (Builder  $query, string $viloyatId) {
            $query->where('viloyat_id', $viloyatId);
        })->when(auth()->user()->maxalla_id, function (Builder $query, string $maxallaId) {
            $query->where('maxalla_id', $maxallaId);
        })->when(auth()->user()->university_id, function (Builder  $query, string $universityId) {
            $query->where('university_id', $universityId);
        })->when($search, function ($query) use ($search) {
        $query->where('full_name', 'ilike', '%'.$search.'%');
        })->with('viloyat', 'tuman', 'maxalla', 'university', 'roles')->paginate($pageSize);
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function getUserById(int $id): User
    {
        return User::find($id)->load('viloyat', 'tuman', 'maxalla', 'university', 'roles');
    }

    /**
     * @param UserPostRequest $request
     * @return User
     */
    public function createUser(UserPostRequest $request): User
    {
        $validated = $request->validated();
        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        $role_id = $validated['role_id'];
        unset($validated['role_id']);

        foreach($role_id as $ri) {
            UserRole::create([
                'user_id' => $user->id,
                'role_id' => $ri,
            ]);
        }

        return $user;
    }

    /**
     * @param UserPutRequest $request
     * @param int $id
     * @return mixed
     */
    public function updateUser(UserPutRequest $request, int $id): User
    {
        $validated = $request->validated();
        $user = User::find($id);
        if(isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }
        $user->update($validated);


        $user->roles()->sync($validated['role_id']);

        return $user;
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function deleteUser(int $id): bool
    {
        $user = User::find($id);

        return $user->delete();
    }
}
