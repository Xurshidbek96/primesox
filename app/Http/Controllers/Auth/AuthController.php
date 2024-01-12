<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends BaseController
{
    public function postRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $user->assignRole([3]);
        $success['token'] =  $user->createToken('MyApp')->plainTextToken;
        $success['name'] =  $user->name;
        $success['role'] = $user->roles[0]['name'] ;

        return $this->sendResponse($success, 'User register successfully.');
    }

    public function postLogin(Request $request)
    {
        $attemp = Auth::attempt(['email' => $request->email, 'password' => $request->password]);

        if ($attemp) {
            $user = Auth::user();
            $user['role'] = $user->roles[0]['name'] ;

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        }
        else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised', 'request' => $attemp]);
        }
    }
}
