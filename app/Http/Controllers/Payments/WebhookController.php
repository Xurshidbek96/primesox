<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WebhookController extends Controller
{
    public function cryptomus(Request $request)
    {
        if (!$request->sign)
            return false;
        $data = file_get_contents('php://input');
        $data = json_decode($data, true);
        $hash = md5(base64_encode(json_encode($data, JSON_UNESCAPED_UNICODE)) . env('CRYPTOMUS_SECRET_KEY'));
        if ($hash !== $request->sign)
            return false;
        $status = $request->status;
        if ($status == "paid") {
            $data = DB::table('orders')->where('id', $request->order_id);
            $update = $data->update(['status' => "paid"]);
            if (!$update) {
                //webhook error send message
            }
        } elseif ($status == "fail" || $status == "system_fail" || $status == "cancel") {
            $data = DB::table('orders')->where('id', $request->order_id);
            $update = $data->update(['status' => "paid"]);
            if (!$update) {
                //webhook error send message
            }
        }
    }


    public function enot(Request $request)
    {
        $sign = $request->header('x-api-sha256') ?? false;
        if (!$sign)
            return false;
        $status = $request->status;
        if ($status == "paid") {
            $data = DB::table('orders')->where('id', $request->order_id);
            $update = $data->update(['status' => "paid"]);
            if (!$update) {
                //webhook error send message
            }
        } elseif ($status == "fail") {
            $data = DB::table('orders')->where('id', $request->order_id);
            $update = $data->update(['status' => "paid"]);
            if (!$update) {
                //webhook error send message
            }
        }
    }
}
