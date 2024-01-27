<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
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

    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleCheckUser(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        // dd($googleUser) ;

        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt(Str::random(8)),
                'ref_id' => $this->refGenerate(),
                'api_key' => Str::random(16),
                // 'google_id' => $request->google_id,
            ]);
            $user->assignRole([3]);

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        } else {
            Auth::login($user);

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        }
    }

    public function googleReturnUser()
    {
        try {
            $userInfo = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return "Not found".$e->getMessage();
        }

        return $userInfo ;
    }

    public function googleCallback(Request $request)
    {
        try {
            $userInfo = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return "Not found".$e->getMessage();
        }
        $user = DB::table('users')->where('email', $userInfo->email);
        if ($user->count() == 0) {
            $input['password'] = bcrypt(Str::random(8));
            $input['email'] = $userInfo->email;
            $input['ref_id'] = $this->refGenerate();
            $input['api_key'] = Str::random(16);
            $user = User::create($input);
            $user->assignRole([3]);
            $success['token'] = $user->createToken('MyApp')->plainTextToken;
            $success['name'] = $userInfo->name;
            $success['role'] = $user->roles[0]['name'];
            return $this->sendResponse($success, 'User register successfully.');
        }

        $attemp = Auth::attempt(['email' => $userInfo->email, 'password' => $userInfo->password]);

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

}
