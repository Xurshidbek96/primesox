<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function connectDB($name, $id){
        return DB::table($name)->where('id', $id);
    }
    public function getShowBusinessInformation($id){
        $data = $this->connectDB('business_informations', $id)->first();

        return $this->checkData($data) ;
    }

    public function postUpdateBusinessInformation(Request $request, $id){
        $requestData = $request->all() ;

        $data = $this->connectDB('business_informations', $id)->first() ;
        if($request->hasFile('file')){

            $request->validate([
                'file' => 'nullable|file|max:2048',
            ]);

            $this->unlink_file('/files/settings/', $data->file ) ;
            $requestData['file'] = $this->upload_file('file', 'files/settings') ;
        }

        $data = $data->update($requestData);

        return $this->checkData($data) ;
    }
}
