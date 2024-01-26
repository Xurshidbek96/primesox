<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BuyProxyController extends Controller
{
    public function postBuy(Request $request)
    {
        $requestData = $request->only(['type']);
        $validator = Validator::make($requestData, [
            'type' => 'required|in:dinamic,static',

        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        //Sotib olish api methodlari
        $proxy = new ProxyController;
        $result = $proxy->postStaticPackageKey();

        //
        $response['status'] = true;
        $response['data'] = $result;
        return $response;
    }
}
