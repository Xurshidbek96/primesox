<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * AdminController handles administrative operations for managing admin users
 * 
 * This controller provides functionality to:
 * - List admin users
 * - Get current authenticated admin
 * - Create new admin users
 * - Update admin user information
 * - Delete admin users
 */
class AdminController extends Controller
{
    /**
     * Display a list of admin users
     * 
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        $admins = User::role('admin')
            ->limit(100)
            ->get();

        return response()->json($admins);
    }

    /**
     * Get the currently authenticated admin user
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    /**
     * Create a new admin user
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function addAdmin(Request $request): JsonResponse
    {
        // Validate input data
        $validator = Validator::make($request->only(['name', 'email', 'password']), [
            'name' => 'nullable|min:3|max:64',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|max:16',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if user already exists (additional check)
        if (User::where('email', $request->email)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'User with this email already exists.'
            ], 409);
        }

        // Create new admin user
        $userData = $request->only(['name', 'email']);
        $userData['password'] = bcrypt($request->password);
        
        $user = User::create($userData);
        $user->assignRole('admin');

        return response()->json([
            'status' => true,
            'message' => 'Admin user created successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->roles->first()->name ?? 'admin'
            ]
        ], 201);
    }

    /**
     * Update admin user information
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function editAdmin(Request $request): JsonResponse
    {
        // Validate input data
        $validator = Validator::make($request->only(['name', 'email', 'password']), [
            'name' => 'required|min:3|max:32',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
            'password' => 'required|min:8|max:16',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Prepare update data
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ];

        // Update user data
        $updated = User::find($request->user()->id)->update($updateData);

        if (!$updated) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update user data.'
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'User data updated successfully.'
        ]);
    }

    /**
     * Delete an admin user
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function deleteAdmin(int $id): JsonResponse
    {
        // Validate ID parameter
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|numeric|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid user ID',
                'errors' => $validator->errors()
            ], 422);
        }

        // Find and delete user
        $user = User::find($id);
        
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'User was successfully removed.'
        ]);
    }
}
