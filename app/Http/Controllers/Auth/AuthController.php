<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * AuthController handles user authentication operations
 * 
 * This controller provides functionality for:
 * - User registration
 * - User login
 * - Google OAuth authentication
 * - Referral system management
 */
class AuthController extends BaseController
{
    /**
     * Generate a random referral code
     *
     * @param int $length Length of the referral code
     * @return string Generated referral code
     */
    private function generateReferralCode(int $length = 8): string
    {
        $characters = range('a', 'z');
        shuffle($characters);
        $string = implode($characters);
        
        return substr($string, 0, $length);
    }

    /**
     * Register a new user
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function postRegister(Request $request): JsonResponse
    {
        // Validate registration data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|same:password',
            'referal' => 'nullable|string|exists:users,ref_id'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray(), 422);
        }

        // Prepare user data
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'ref_id' => $this->generateReferralCode(),
            'api_key' => Str::random(16),
            'proxy_login' => Str::random(12),
            'proxy_password' => Str::random(10),
        ];

        // Create user and assign role
        $user = User::create($userData);
        $user->assignRole('user'); // Assuming role ID 3 is 'user'

        // Handle referral system
        if ($request->filled('referal')) {
            $this->processReferral($request->referal, $user->id);
        }

        // Generate authentication token
        $token = $user->createToken('MyApp')->plainTextToken;

        $response = [
            'token' => $token,
            'name' => $user->name,
            'role' => $user->roles->first()->name ?? 'user'
        ];

        return $this->sendResponse($response, 'User registered successfully.', 201);
    }

    /**
     * Authenticate user login
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function postLogin(Request $request): JsonResponse
    {
        // Validate login credentials
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray(), 422);
        }

        // Attempt authentication
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('LaravelSanctumAuth')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'User logged in successfully',
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->roles->first()->name ?? 'user'
                ]
            ]);
        }

        return $this->sendError('Unauthorized', ['error' => 'Invalid credentials'], 401);
    }

    /**
     * Authenticate user via Google OAuth
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function postByGoogle(Request $request): JsonResponse
    {
        // Validate access token
        if (!$request->filled('access_token')) {
            return $this->sendError('Unauthorized', ['error' => 'Access token is required'], 401);
        }

        try {
            // Get user info from Google API
            $googleResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $request->access_token,
            ])->get('https://www.googleapis.com/oauth2/v3/userinfo');

            $googleUser = $googleResponse->json();

            if (!isset($googleUser['email'])) {
                return $this->sendError('Unauthorized', ['error' => 'Invalid Google token'], 401);
            }

            // Check if user exists
            $existingUser = User::where('email', $googleUser['email'])->first();

            if ($existingUser) {
                // Login existing user
                Auth::login($existingUser);
                $token = $existingUser->createToken('GoogleOAuth')->plainTextToken;

                return response()->json([
                    'success' => true,
                    'message' => 'User logged in successfully',
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'user' => [
                        'id' => $existingUser->id,
                        'name' => $existingUser->name,
                        'email' => $existingUser->email,
                        'role' => $existingUser->roles->first()->name ?? 'user'
                    ]
                ]);
            }

            // Create new user from Google data
            $newUser = User::create([
                'name' => $googleUser['name'] ?? ($googleUser['given_name'] . ' ' . $googleUser['family_name']),
                'email' => $googleUser['email'],
                'password' => bcrypt(Str::random(16)), // Random password for OAuth users
                'ref_id' => $this->generateReferralCode(),
                'api_key' => Str::random(16),
                'proxy_login' => Str::random(12),
                'proxy_password' => Str::random(10),
            ]);

            $newUser->assignRole('user');
            $token = $newUser->createToken('GoogleOAuth')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'User registered and logged in successfully',
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $newUser->id,
                    'name' => $newUser->name,
                    'email' => $newUser->email,
                    'role' => $newUser->roles->first()->name ?? 'user'
                ]
            ], 201);

        } catch (\Exception $e) {
            return $this->sendError('Authentication failed', ['error' => 'Google authentication error'], 500);
        }
    }

    /**
     * Process referral system when user registers with a referral code
     *
     * @param string $referralCode
     * @param int $newUserId
     * @return void
     */
    private function processReferral(string $referralCode, int $newUserId): void
    {
        $referrer = User::where('ref_id', $referralCode)->first();
        
        if ($referrer) {
            // Update referrer's stats and balance
            $referrer->increment('refs');
            $referrer->increment('balance', 10);
            $referrer->increment('ref_amount', 10);

            // Log referral history
            DB::table('referal_history')->insert([
                'user_id' => $newUserId,
                'ref_id' => $referrer->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
