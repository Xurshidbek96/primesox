<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * WebhookController handles payment provider webhooks
 * 
 * This controller provides functionality for:
 * - Processing Cryptomus payment webhooks
 * - Processing Enot payment webhooks
 * - Updating user balances based on payment status
 * - Recording transaction history
 */
class WebhookController extends Controller
{
    /**
     * Payment status constants
     */
    private const STATUS_PAID = 'paid';
    private const STATUS_SYSTEM_FAIL = 'system_fail';
    private const STATUS_REJECT = 'reject';

    /**
     * Handle Cryptomus payment webhook
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function cryptomus(Request $request): JsonResponse
    {
        // Validate signature presence
        if (!$request->sign) {
            Log::warning('Cryptomus webhook: Missing signature');
            return response()->json(['status' => false], 400);
        }

        // Get and decode webhook data
        $rawData = file_get_contents('php://input');
        $webhookData = json_decode($rawData, true);
        
        if (!$webhookData) {
            Log::error('Cryptomus webhook: Invalid JSON data');
            return response()->json(['status' => false], 400);
        }

        // Verify webhook signature
        if (!$this->verifyCryptomusSignature($webhookData, $request->sign)) {
            Log::warning('Cryptomus webhook: Invalid signature');
            return response()->json(['status' => false], 401);
        }

        // Validate required fields
        if (!$request->user_id || !$request->amount) {
            Log::warning('Cryptomus webhook: Missing required fields');
            return response()->json(['status' => false], 400);
        }

        // Verify user exists
        if (!$this->userExists($request->user_id)) {
            Log::warning("Cryptomus webhook: User {$request->user_id} not found");
            return response()->json(['status' => false], 404);
        }

        // Process payment based on status
        $paymentStatus = $this->processCryptomusPayment($request);
        
        // Record transaction
        $this->recordTransaction(
            $request->user_id,
            $request->amount,
            $request->currency ?? 'USD',
            'cryptomus',
            $paymentStatus,
            $request->all()
        );

        Log::info("Cryptomus webhook processed successfully for user {$request->user_id}");
        return response()->json(['status' => true]);
    }

    /**
     * Handle Enot payment webhook
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function enot(Request $request): JsonResponse
    {
        // Validate signature and required fields
        $signature = $request->header('x-api-sha256');
        $secretKey = config('services.enot.secret_key');

        if (!$signature || !$request->user_id || $signature !== $secretKey) {
            Log::warning('Enot webhook: Invalid signature or missing fields');
            return response()->json(['status' => false], 401);
        }

        // Verify user exists
        if (!$this->userExists($request->user_id)) {
            Log::warning("Enot webhook: User {$request->user_id} not found");
            return response()->json(['status' => false], 404);
        }

        // Process payment based on status
        $paymentStatus = $this->processEnotPayment($request);
        
        // Record transaction
        $this->recordTransaction(
            $request->user_id,
            $request->amount,
            $request->currency ?? 'USD',
            'enot',
            $paymentStatus,
            $request->all()
        );

        Log::info("Enot webhook processed successfully for user {$request->user_id}");
        return response()->json(['status' => true]);
    }

    /**
     * Verify Cryptomus webhook signature
     *
     * @param array $data
     * @param string $signature
     * @return bool
     */
    private function verifyCryptomusSignature(array $data, string $signature): bool
    {
        // Remove signature from data for verification
        unset($data['sign']);
        
        $secretKey = config('services.cryptomus.secret_key');
        $expectedHash = md5(base64_encode(json_encode($data, JSON_UNESCAPED_UNICODE)) . $secretKey);
        
        return hash_equals($expectedHash, $signature);
    }

    /**
     * Check if user exists
     *
     * @param int $userId
     * @return bool
     */
    private function userExists(int $userId): bool
    {
        return DB::table('users')->where('id', $userId)->exists();
    }

    /**
     * Process Cryptomus payment and update user balance
     *
     * @param Request $request
     * @return string
     */
    private function processCryptomusPayment(Request $request): string
    {
        $status = $request->status;

        if ($status === 'paid') {
            $updated = DB::table('users')
                ->where('id', $request->user_id)
                ->increment('balance', $request->amount);

            return $updated ? self::STATUS_PAID : self::STATUS_SYSTEM_FAIL;
        }

        if (in_array($status, ['fail', 'system_fail', 'cancel'])) {
            return self::STATUS_SYSTEM_FAIL;
        }

        return self::STATUS_SYSTEM_FAIL;
    }

    /**
     * Process Enot payment and update user balance
     *
     * @param Request $request
     * @return string
     */
    private function processEnotPayment(Request $request): string
    {
        $status = $request->status;

        if ($status === 'success') {
            $updated = DB::table('users')
                ->where('id', $request->user_id)
                ->increment('balance', $request->amount);

            return $updated ? self::STATUS_PAID : self::STATUS_SYSTEM_FAIL;
        }

        if (in_array($status, ['expired', 'refund', 'fail'])) {
            return self::STATUS_REJECT;
        }

        return self::STATUS_SYSTEM_FAIL;
    }

    /**
     * Record transaction in database
     *
     * @param int $userId
     * @param float $amount
     * @param string $currency
     * @param string $provider
     * @param string $status
     * @param array $callbackData
     * @return void
     */
    private function recordTransaction(
        int $userId,
        float $amount,
        string $currency,
        string $provider,
        string $status,
        array $callbackData
    ): void {
        DB::table('transactions')->insert([
            'user_id' => $userId,
            'amount' => $amount,
            'currency' => $currency,
            'payment_provider' => $provider,
            'status' => $status,
            'callback_data' => json_encode($callbackData),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
