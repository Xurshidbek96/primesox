<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * ReferalController handles referral system operations
 * 
 * This controller provides functionality for:
 * - Getting referral information and statistics
 * - Managing referral history
 * - Calculating referral rewards
 */
class ReferalController extends Controller
{
    /**
     * Referral reward amount in USDT
     */
    private const REFERRAL_REWARD_AMOUNT = 10;
    
    /**
     * Referral reward currency
     */
    private const REFERRAL_REWARD_CURRENCY = 'USDT';
    
    /**
     * Maximum number of referrals to display
     */
    private const MAX_REFERRALS_DISPLAY = 100;

    /**
     * Get referral information and statistics for the authenticated user
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getInfo(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if (!$user || !$user->id) {
            return response()->json([
                'status' => false, 
                'data' => [],
                'message' => 'User not authenticated'
            ], 401);
        }

        $userId = $user->id;
        
        // Get referral history with user details
        $referralQuery = DB::table('referal_history')
            ->join('users', function ($join) use ($userId) {
                $join->on('referal_history.ref_id', '=', 'users.id')
                    ->where('referal_history.user_id', '=', $userId);
            })
            ->select('users.name', 'referal_history.created_at');

        $referralData = [
            'referal' => [
                'amount' => self::REFERRAL_REWARD_AMOUNT,
                'currency' => self::REFERRAL_REWARD_CURRENCY
            ],
            'my_balance' => $user->balance ?? 0,
            'my_link' => $this->generateReferralLink($user->ref_id),
            'total' => $referralQuery->count(),
            'data' => $referralQuery->limit(self::MAX_REFERRALS_DISPLAY)->get()
        ];

        return response()->json([
            'status' => true,
            'data' => $referralData
        ]);
    }

    /**
     * Generate referral link for the user
     *
     * @param string|null $refId
     * @return string
     */
    private function generateReferralLink(?string $refId): string
    {
        $baseUrl = config('app.frontend_url', 'https://primesox.io');
        return $refId ? "{$baseUrl}/{$refId}" : $baseUrl;
    }
}
