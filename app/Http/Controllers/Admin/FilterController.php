<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilterController extends Controller
{
    // Client filter
    public function getClients()
    {

        $email = isset($_GET['email']) ? $_GET['email'] : null;
        $status = isset($_GET['status']) ? $_GET['status'] : null;

        $data = DB::table('users');
        if ($email != null) $data = $data->where('email', $email);
        if ($status != null) $data = $data->where('status', $status);
       

        $data = $data->orderBy('id', 'DESC')->get();
        $result = $data->count();

        return response()->json(['result' => $result, 'data' => $data]);
    }
}
