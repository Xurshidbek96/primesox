<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    /**
     * Document show using {id}
     */
    public function getShow($id)
    {
        $data = DB::table('documents')->where('id', $id)->first();

        return $this->checkData($data);
    }


    /**
     * Document update using {id}
     */
    public function postUpdate(Request $request, $id)
    {
        $requestData = $request->only(['terms', 'privacy_policy', 'cookie_policy', 'cancellation_policy', 'service_level']);
        $validator = Validator::make($requestData, [
            'terms' => 'nullable|min:5',
            'privacy_policy' => 'nullable|min:5',
            'cookie_policy' => 'nullable|min:5',
            'cancellation_policy' => 'nullable|min:5',
            'service_level' => 'nullable|min:5'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('documents')->where('id', $id);
        if ($data->count() == 0) {
            $insert = DB::table('documents')->insertGetId($requestData);
            if (!$insert) {
                $response['status'] = false;
                $response['message'] = "Update error!";
                return response()->json($response);
            }
            $response['status'] = true;
            $response['message'] = "Update success!";
            return response()->json($response);
        }

        if (count($requestData) == 0) {
            $response['status'] = true;
            $response['message'] = "Update columns not found!";
            return response()->json($response);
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
