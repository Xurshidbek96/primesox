<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function show()
    {
        $data = User::role('admin')->limit(100)->get();

        return $data;
    }

    public function me(Request $request)
    {
        return $request->user();
    }
    public function addAdmin(Request $request)
    {
        $input = $request->only(['name', 'email','password']);
        $validator = Validator::make($input, [
            'name' => 'nullable|min:3|max:64',
            'email' => 'required|email',
            'password' => 'required|min:8|max:16',
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $userCheck = User::where('email', $request->email);
        if ($userCheck->count() > 0)
            return response()->json(['status' => false, 'message' => "User already available."]);
        $input['password'] = bcrypt($request->password);
        $user = User::create($input);
        $user->assignRole([2]);
        $success['status'] = true;
        $success['message'] = "User register successfully.";
        $success['user']['id'] = $user->id;
        $success['user']['role'] = $user->roles[0]['name'];

        return response()->json($success);
    }


    public function editAdmin(Request $request)
    {
        $input = $request->only(['name','email','password']);
        $validator = Validator::make($input, [
            'name' => 'required|min:3|max:32',
            'email' => 'required|email',
            'password' => 'required|min:8|max:16',
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $input['name'] = $request->name;
        $input['email'] = $request->email;
        $input['password'] = bcrypt($request->password);
        $update = User::find($request->user()->id)->update($input);
        if (!$update) {
                $response['data'] = "User data update error.";
                return response()->json($response);
        }
        $success['status'] = true;
        $success['message'] = "User data updated.";

        return response()->json($success);
    }


    public function deleteAdmin($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $userCheck = User::find($id);
        if (!$userCheck)
            return response()->json(['status' => false, 'message' => "User not found."]);
        $userCheck->delete();
        $success['status'] = true;
        $success['message'] = "User was successfully removed.";

        return response()->json($success);
    }
}
