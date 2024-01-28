<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function settings($table){
        $data = DB::table($table)->first() ;
        return $this->checkData($data) ;
    }
}
