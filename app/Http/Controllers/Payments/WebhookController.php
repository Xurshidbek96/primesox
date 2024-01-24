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
        if ($hash !== $request->sign || !$request->user_id || !$request->amount)
            return false;
        $status = $request->status;

        $user = DB::table('users')->where('id', $request->user_id);
        if ($user->count() == 0)
            return false;

        if ($status == "paid") {
            $update = DB::update('UPDATE users SET balance = balance + ? WHERE id = ?', [$request->amount, $request->user_id]);
            if (!$update)
                $payment_status = 'system_fail';
        } elseif ($status == "fail" || $status == "system_fail" || $status == "cancel") {
            $update = DB::update('UPDATE users SET balance = balance + ? WHERE id = ?', [$request->amount, $request->user_id]);
            if (!$update)
                $payment_status = 'reject';

            $payment_status = 'system_fail';
        }
        DB::insert('insert into transactions set amount=?,currency=?,payment_provider=?,status=?,callback_data=?', [$request->amount, $request->currency, 'cryptomus', $payment_status, json_encode($request->all())]);
        return true;
    }


    public function enot(Request $request)
    {
        $sign = $request->header('x-api-sha256') ?? false;
        if (!$sign || !$request->user_id)
            return false;
        $status = $request->status;

        $user = DB::table('users')->where('id', $request->user_id);
        if ($user->count() == 0)
            return false;

        if ($status == "paid") {
            $update = DB::update('UPDATE users SET balance = balance + ? WHERE id = ?', [$request->amount, $request->user_id]);
            if (!$update)
                $payment_status = 'system_fail';

        } elseif ($status == "fail") {
            $update = DB::update('UPDATE users SET balance = balance + ? WHERE id = ?', [$request->amount, $request->user_id]);
            if (!$update)
                $payment_status = 'system_fail';

            $payment_status = 'reject';
        }
        DB::insert('insert into transactions set amount=?,currency=?,payment_provider=?,status=?,callback_data=?', [$request->amount, $request->currency, 'cryptomus', $payment_status, json_encode($request->all())]);
        return true;
    }
}
