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

    


    /**
     * Business show using {id}
     */
    public function postUpdateAnalytics(Request $request, $id)
    {
        $requestData = $request->only(['type','analytic']);
        $validator = Validator::make($requestData, [
            'type' => 'required|in:google,bin,yandex',
            'analytic' => 'required|min:10|max:300',
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('business_informations')->where('id', $id);
        if ($data->count() == 0) {
            $response['status'] = false;
            $response['message'] = "Business not found!";
            return response()->json($response);
        }

        if (count($requestData) == 0) {
            $response['status'] = true;
            $response['message'] = "Update columns not found!";
            return response()->json($response);
        }
        $updateColumns = [];
        if($request->type == "google") $updateColumns['google_analytic'] = $request->analytic;
        if($request->type == "bin") $updateColumns['bin_analytic'] = $request->analytic;
        if($request->type == "yandex") $updateColumns['yandex_analytic'] = $request->analytic;
        $update = $data->update($updateColumns);
        if (!$update) {
            $response['status'] = false;
            $response['message'] = "Update error!";
            return response()->json($response);
        }

        return $this->checkData($update);
    }


    /**
     * Business show using {id}
     */
    public function postUpdateDocuments(Request $request, $id)
    {
        $requestData = $request->only(['type','analytic']);
        $validator = Validator::make($requestData, [
            'type' => 'required|in:google,bin,yandex',
            'analytic' => 'required|min:10|max:300',
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('business_informations')->where('id', $id);
        if ($data->count() == 0) {
            $response['status'] = false;
            $response['message'] = "Business not found!";
            return response()->json($response);
        }

        if (count($requestData) == 0) {
            $response['status'] = true;
            $response['message'] = "Update columns not found!";
            return response()->json($response);
        }
        $updateColumns = [];
        if($request->type == "google") $updateColumns['google_analytic'] = $request->analytic;
        if($request->type == "bin") $updateColumns['bin_analytic'] = $request->analytic;
        if($request->type == "yandex") $updateColumns['yandex_analytic'] = $request->analytic;
        $update = $data->update($updateColumns);
        if (!$update) {
            $response['status'] = false;
            $response['message'] = "Update error!";
            return response()->json($response);
        }

        return $this->checkData($update);
    }
}
