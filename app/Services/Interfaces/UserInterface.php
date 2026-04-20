<?php

namespace App\Services\Interfaces;

use App\Http\Requests\UserPostRequest;
use App\Http\Requests\UserPutRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserInterface
{
    public function getUsers(Request $request): LengthAwarePaginator;

    public function getUserById(int $id): User;

    public function createUser(UserPostRequest $request): User;

    public function updateUser(UserPutRequest $request, int $id): User;

    public function deleteUser(int $id): bool;
}
