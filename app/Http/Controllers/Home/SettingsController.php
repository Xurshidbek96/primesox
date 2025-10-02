<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * SettingsController handles dynamic settings retrieval
 * 
 * This controller provides functionality for:
 * - Retrieving settings from various database tables
 * - Dynamic table-based configuration access
 */
class SettingsController extends Controller
{
    /**
     * List of allowed tables for security
     */
    private const ALLOWED_TABLES = [
        'site_settings',
        'app_settings',
        'general_settings',
        'payment_settings',
        'email_settings'
    ];

    /**
     * Get settings from specified table
     *
     * @param string $table The table name to retrieve settings from
     * @return JsonResponse
     */
    public function settings(string $table): JsonResponse
    {
        // Validate table name for security
        if (!in_array($table, self::ALLOWED_TABLES)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid table name'
            ], 400);
        }

        try {
            $settings = DB::table($table)->first();
            
            if (!$settings) {
                return response()->json([
                    'status' => false,
                    'message' => 'Settings not found'
                ], 404);
            }

            return $this->checkData($settings);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving settings'
            ], 500);
        }
    }
}
