<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BusinessInformationController extends Controller
{
    /**
     * Connect {table} 
     */
    public function connectDB($name, $id)
    {
        return DB::table($name)->where('id', $id);
    }


    /**
     * Business show using {id}
     */
    public function getShowBusinessInformation($id)
    {
        $data = $this->connectDB('business_informations', $id)->first();

        return $this->checkData($data);
    }


    /**
     * Business Information update using {id}
     */
    public function postUpdateBusinessInformation(Request $request, $id)
    {
        $requestData = $request->all();

        $data = $this->connectDB('business_informations', $id);
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'nullable|file|max:2048',
            ]);
            $dataGet = $data->first();
            $this->unlink_file('/files/settings/', $dataGet->file);
            $requestData['file'] = $this->upload_file('file', 'files/settings');
        }

        $update = $data->update($requestData);
        if (!$update) {
            $response['status'] = false;
            $response['message'] = "Update error!";
            return response()->json($response);
        }

        return $this->checkData($update);
    }
}
