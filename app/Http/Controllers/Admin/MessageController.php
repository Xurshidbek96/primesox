<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function getAll(){
        $data = DB::table('messages')->latest()->get() ;
        return $this->checkData($data) ;
    }

    public function getShow($id){
        $data = DB::table('messages')->where('id', $id) ;
        $data->update(['adminShow' => 1]);
        return $this->checkData($data->first()) ;
    }
}
