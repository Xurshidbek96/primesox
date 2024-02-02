<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionsController extends Controller
{
    public function show($page)
    {
        if (!$page || !is_numeric($page))
            return response()->json(['status' => false, 'data' => null]);
        $limit = ($page - 1) * 10;
        //$transactions = DB::select("select user_id, amount, currency, payment_provider, created_at, status from transactions order by id desc limit {$limit},10");
        $transactions = DB::table('transactions')->select('id', 'user_id', 'amount', 'currency', 'payment_provider', 'created_at', 'status');
        $total_count = $transactions->count();
        $transaction_data = $transactions->orderBy('id', 'DESC')->offset($limit)->limit(10);
        $data = $transaction_data->get();
        $count = $data->count();
        return response()->json(['status' => true, 'data' => $data, 'count' => $count, 'total_count' => $total_count]);
    }
}
