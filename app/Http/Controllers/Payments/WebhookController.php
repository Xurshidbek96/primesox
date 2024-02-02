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
            return response()->json(['status' => false]);
        $data = file_get_contents('php://input');
        $data = json_decode($data, true);
        unset($data->sign);
        $secretKey = env('CRYPTOMUS_SECRET_KEY', null);
        $hash = md5(base64_encode(json_encode($data, JSON_UNESCAPED_UNICODE)) . $secretKey);
        if ($hash !== $request->sign || !$request->user_id || !$request->amount)
            return response()->json(['status' => false]);
        $status = $request->status;

        $user = DB::table('users')->where('id', $request->user_id);
        if ($user->count() == 0)
            return response()->json(['status' => false]);

        if ($status == "paid") {
            $update = DB::update('UPDATE users SET balance = balance + ? WHERE id = ?', [$request->amount, $request->user_id]);
            if (!$update)
                $payment_status = 'system_fail';
            $payment_status = 'paid';
        } elseif ($status == "fail" || $status == "system_fail" || $status == "cancel") {
            $payment_status = 'system_fail';
        }
        DB::insert('insert into transactions set user_id=?,amount=?,currency=?,payment_provider=?,status=?,callback_data=?', [$request->user_id,$request->amount, $request->currency, 'cryptomus', $payment_status, json_encode($request->all())]);
        return response()->json(['status' => true]);
    }


    public function enot(Request $request)
    {
        $sign = $request->header('x-api-sha256') ?? false;
        $apiKey = env('ENOT_API_KEY', null);
        $secretKey = env('ENOT_SECRET_KEY', null);
        if (!$sign || !$request->user_id || $sign !== $secretKey)
            return response()->json(['status' => false]);
        $status = $request->status;

        $user = DB::table('users')->where('id', $request->user_id);
        if ($user->count() == 0)
            return response()->json(['status' => false]);

        if ($status == "success") {
            $update = DB::update('UPDATE users SET balance = balance + ? WHERE id = ?', [$request->amount, $request->user_id]);
            if (!$update)
                $payment_status = 'system_fail';
            $payment_status = 'paid';
        } elseif ($status == "expired" || $status == "refund" || $status == "fail") {
            $payment_status = 'reject';
        }
        DB::insert('insert into transactions set user_id=?,amount=?,currency=?,payment_provider=?,status=?,callback_data=?', [$request->user_id,$request->amount, $request->currency, 'cryptomus', $payment_status, json_encode($request->all())]);
        return response()->json(['status' => true]);
    }
}
