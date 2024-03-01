<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends BaseController
{
    public function refGenerate($strlen = 8)
    {
        $rand = range('a', 'z');
        shuffle($rand);
        $string = implode($rand);
        return substr($string, 0, $strlen);
    }
    public function postRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $input['ref_id'] = $this->refGenerate();
        $input['api_key'] = Str::random(16);
        $input['proxy_login'] = Str::random(12);
        $input['proxy_password'] = Str::random(10);
        $user = User::create($input);
        $user->assignRole([3]);
        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $success['name'] = $user->name;
        $success['role'] = $user->roles[0]['name'];

        if (isset($input['referal'])) {
            $check = DB::table('users')->where('ref_id', $input['referal']);
            if ($check->count() > 0) {
                DB::update("update users set refs = refs + 1, balance = balance + 10, ref_amount = ref_amount + 10 where ref_id = ?", [$input['referal']]);
                DB::insert("insert into referal_history set user_id = ?, ref_id = ?", [$success['role'], $check->first()['id']]);
            }
        }

        return $this->sendResponse($success, 'User register successfully.');
    }

    public function postLogin(Request $request)
    {
        $attemp = Auth::attempt(['email' => $request->email, 'password' => $request->password]);

        if ($attemp) {
            $user = Auth::user();
            $user['role'] = $user->roles[0]['name'];

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised', 'request' => $attemp]);
        }
    }

    public function postByGoogle(Request $request)
    {
        if (!$request->access_token)
            return response()->json(['status' => false, 'message' => "Unauthorised"]);
        $access_token = $request->access_token;
        $requestData = Http::withHeaders([
            'Authorization' => 'Bearer ' . $access_token,
        ])->get('https://www.googleapis.com/oauth2/v3/userinfo');
        // return $requestData ;
        $response = json_decode($requestData);
        if (!$response->email)
            return response()->json(['status' => false, 'message' => "Unauthorised"]);
        $user = DB::table('users')->where('email', $response->email)->first();
        if (!$user) {
            $input['password'] = bcrypt(Str::random(8));
            $input['email'] = $response->email;
            $input['name'] = $response->name;
            $input['ref_id'] = $this->refGenerate();
            $input['api_key'] = Str::random(16);
            $input['proxy_login'] = Str::random(12);
            $input['proxy_password'] = Str::random(10);
            $user = User::create($input);
            $user->assignRole([3]);
            $success['token'] = $user->createToken('Google0Auth')->plainTextToken;
            $success['name'] = $response->given_name . ' ' . $response->family_name;
            $success['role'] = $user->roles[0]['name'];
            $success['token_type'] = 'Bearer';
            $success['message'] = 'User register successfully.';
            $success['status'] = true;
            return response()->json($success);
        }

        if ($user) {

            $success = Auth::loginUsingId($user->id);

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $success->createToken('Google0Auth')->plainTextToken,
                'token_type' => 'Bearer',
                'role' => $success->roles[0]['name'],
                'user' => $success
            ]);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised']);
        }


    }

}
