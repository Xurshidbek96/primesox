<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReferalController extends Controller
{
    //
    public function getInfo(Request $request)
    {
        $userInfo = $request->user();
        $userId = $userInfo->id;
        if (!$userId)
            return response()->json(['status' => false, 'data' => []]);
        $userData = DB::table('referal_history')
            ->join('users', function ($join) use ($userId) {
                $join->on('referal_history.ref_id', '=', 'users.id')
                    ->where('referal_history.user_id', '=', $userId);
            })
            ->select('users.name', 'referal_history.created_at');

        $data = [
            'referal' => [
                'amount' => 10,
                'currency' => "USDT"
            ],
            'my_balance' => $userInfo->balance,
            'my_link' => "https://proxyma.io/" . $userInfo->ref_id,
            'total' => $userData->count(),
            'data' => $userData->limit(100)->get()
        ];
        return response()->json($data);
    }
}
