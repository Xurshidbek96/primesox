<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * ProfileController handles user profile management operations
 * 
 * This controller provides functionality for:
 * - Getting user profile information
 * - Updating user password
 * - Updating user email
 * - Updating user telegram
 * - Retrieving user orders
 */
class ProfileController extends Controller
{
    /**
     * Get the currently authenticated user
     *
     * @return User
     */
    private function getAuthenticatedUser(): User
    {
        return User::find(auth()->id());
    }

    /**
     * Get user profile information with role
     *
     * @return JsonResponse
     */
    public function getUser(): JsonResponse
    {
        $user = $this->getAuthenticatedUser();
        $userData = $user->toArray();
        $userData['role'] = $user->roles->first()->name ?? 'user';

        return $this->checkData($userData);
    }

    /**
     * Update user password
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function postUpdatePassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $this->getAuthenticatedUser();
        $updated = $user->update([
            'password' => bcrypt($request->password),
        ]);

        return $this->checkData($updated);
    }

    /**
     * Update user email address
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function postUpdateEmail(Request $request): JsonResponse
    {
        $user = $this->getAuthenticatedUser();
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email,' . $user->id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $updated = $user->update([
            'email' => $request->email
        ]);

        return $this->checkData($updated);
    }

    /**
     * Update user telegram handle
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function postUpdateTelegram(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'telegram' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $this->getAuthenticatedUser();
        $updated = $user->update([
            'telegram' => $request->telegram,
        ]);

        return $this->checkData($updated);
    }

    /**
     * Get user's orders with total count
     *
     * @return JsonResponse
     */
    public function getMyOrders(): JsonResponse
    {
        $userId = auth()->id();
        
        $ordersData = [
            'total' => Order::where('user_id', $userId)->count(),
            'orders' => OrderResource::collection(
                Order::where('user_id', $userId)
                    ->latest()
                    ->get()
            )
        ];

        return $this->checkData($ordersData);
    }
}
