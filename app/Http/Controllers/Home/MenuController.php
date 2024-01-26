<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    /**
     * Menu show all
     */
    public function show()
    {
        $menus = DB::table('menus')->limit(100)->get();
        $sideMenus = DB::table('side_menus')->limit(100)->get();
        $response['status'] = true;
        $response['menus'] = $menus;
        $response['side_menus'] = $sideMenus;
        return response()->json($response);
    }
}
