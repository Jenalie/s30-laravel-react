<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function store(StoreUserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $user = User::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
            ]);

            $user->roles()->attach($validated['role']);

            DB::commit();

            return response()->json([
                'message' => 'User created successfully.',
                'data' => $user->load('roles'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to create user.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function index(): JsonResponse
    {
        $roleName = request()->query('role');

        if ($roleName) {
            $users = User::whereHas('roles', function ($q) use ($roleName) {
                $q->where('name', $roleName);
            })->with('roles')->get();
        } else {
            $users = User::with('roles')->get();
        }

        return response()->json($users);
    }
}