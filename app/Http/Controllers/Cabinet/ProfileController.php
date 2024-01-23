<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function user(){
        $id = auth()->user()->id ;
        return User::find($id) ;
    }
    public function getUser(){
        $data = $this->user() ;
        $data['role'] = $this->user()->roles[0]['name'];
        return $this->checkData($data) ;
    }

    public function postUpdatePassword(Request $request){
        $user =  $this->user() ;

        $validated = $request->validateWithBag('updatePassword', [
            // 'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $data =  $user->update([
            'password' =>bcrypt($validated['password']),
        ]);

        return $this->checkData($data) ;
    }

    public function postUpdateTelegram(Request $request){
        $request->validate(['telegram' => 'required']);
        $data =  $this->user()->update([
            'telegram' => $request->telegram,
        ]);
        return $this->checkData($data) ;
    }
}
