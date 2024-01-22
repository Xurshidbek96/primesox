<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function getAllClients()
    {
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        $user =  User::role('client') ;
        $users = $user->skip($offset)->take($perPage)->latest()->get();

        $total = $user->count();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $users,
        ]);
    }

    public function getShowClient(User $user)
    {
        return $this->checkData($user) ;
    }

    public function postUpdateClient(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $requestData = $request->all();

        $data = $user->update($requestData) ;
        return $this->checkData($data) ;

    }

    public function postUpdatePasswordClient(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);

        $data = $user->update([
            'password' => Hash::make($request->password),
        ]);

        return $this->checkData($data);
    }

    public function postblockAccount(Request $request, $id){
        $request->validate([
            'block_account' => 'required|numeric'
        ]);

        // return $request ;

        $data = User::find($id)->update([
            'block_account' => $request->block_account
        ]);

        return $this->checkData($data) ;
    }

}
