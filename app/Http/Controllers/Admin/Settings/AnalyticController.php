<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AnalyticController extends Controller
{
    /**
     * Analytic show using {id}
     */
    public function getShow($id)
    {
        $data = DB::table('analytics')->where('id', $id)->first();

        return $this->checkData($data);
    }


    /**
     * Analytic update using {id}
     */
    public function postUpdate(Request $request, $id)
    {
        $requestData = $request->only(['type', 'analytic']);
        $validator = Validator::make($requestData, [
            'type' => 'required|in:google,bin,yandex',
            'analytic' => 'required|min:10|max:500'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('analytics')->where('id', $id);
        $insertData[$request->type.'_analytic'] = $request->analytic;
        if ($data->count() == 0) {
            $insert = DB::table('analytics')->insertGetId($insertData);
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

        $update = $data->update($insertData);
        if (!$update) {
            $response['status'] = false;
            $response['message'] = "Update error!";
            return response()->json($response);
        }

        return $this->checkData($update);
    }
}
