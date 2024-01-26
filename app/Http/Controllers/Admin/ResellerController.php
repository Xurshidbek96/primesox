<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ResellerController extends Controller
{
    public function all(){
        $data = User::role('reseller')->latest()->get();

        return $this->checkData($data);
    }
    public function add(Request $request)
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
            return response()->json(['status' => false, 'message' => "Reseller already available."]);
        $input['password'] = bcrypt($request->password);
        $user = User::create($input);
        $user->assignRole([4]);
        $success['status'] = true;
        $success['message'] = "Reseller register successfully.";
        $success['user']['id'] = $user->id;
        $success['user']['role'] = $user->roles[0]['name'];

        return response()->json($success);
    }

    public function show($id){
        $data = User::find($id) ;
        return $this->checkData($data) ;
    }

    public function putEdit(Request $request, $id){
        $data = User::find($id)->update($request->all()) ;

        return $this->checkData($data) ;
    }

    public function deleteDelete(Request $request, $id){
        $data = User::find($id)->update($request->all()) ;

        return $this->checkData($data) ;
    }
}
