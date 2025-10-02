<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * MenuController handles menu data retrieval
 * 
 * This controller provides functionality for:
 * - Retrieving main navigation menus
 * - Retrieving side navigation menus
 * - Managing menu display data
 */
class MenuController extends Controller
{
    /**
     * Maximum number of menu items to retrieve
     */
    private const MAX_MENU_ITEMS = 100;

    /**
     * Get all menu data including main menus and side menus
     *
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        try {
            $menus = DB::table('menus')
                ->limit(self::MAX_MENU_ITEMS)
                ->get();

            $sideMenus = DB::table('side_menus')
                ->limit(self::MAX_MENU_ITEMS)
                ->get();

            return response()->json([
                'status' => true,
                'data' => [
                    'menus' => $menus,
                    'side_menus' => $sideMenus
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving menu data'
            ], 500);
        }
    }
}
