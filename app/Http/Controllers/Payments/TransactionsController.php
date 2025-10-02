<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * TransactionsController handles transaction data retrieval
 * 
 * This controller provides functionality for:
 * - Retrieving paginated transaction history
 * - Managing transaction display data
 * - Handling transaction statistics
 */
class TransactionsController extends Controller
{
    /**
     * Number of transactions per page
     */
    private const TRANSACTIONS_PER_PAGE = 10;

    /**
     * Get paginated transactions
     *
     * @param int $page The page number for pagination
     * @return JsonResponse
     */
    public function show(int $page): JsonResponse
    {
        // Validate page parameter
        if (!$page || $page < 1) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid page number'
            ], 400);
        }

        try {
            // Calculate offset for pagination
            $offset = ($page - 1) * self::TRANSACTIONS_PER_PAGE;

            // Build query for transactions
            $transactionsQuery = DB::table('transactions')
                ->select([
                    'id',
                    'user_id',
                    'amount',
                    'currency',
                    'payment_provider',
                    'created_at',
                    'status'
                ]);

            // Get total count for pagination info
            $totalCount = $transactionsQuery->count();

            // Get paginated transactions
            $transactions = $transactionsQuery
                ->orderBy('id', 'DESC')
                ->offset($offset)
                ->limit(self::TRANSACTIONS_PER_PAGE)
                ->get();

            $currentCount = $transactions->count();

            return response()->json([
                'status' => true,
                'data' => $transactions,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => self::TRANSACTIONS_PER_PAGE,
                    'current_count' => $currentCount,
                    'total_count' => $totalCount,
                    'total_pages' => ceil($totalCount / self::TRANSACTIONS_PER_PAGE)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving transactions'
            ], 500);
        }
    }
}
