<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    /**
     * Document show using {id}
     */
    public function getShow()
    {
        $data = DB::table('menus')->limit(100)->get();

        return $this->checkData($data);
    }


    /**
     * Document update using {id}
     */
    public function postUpdate(Request $request, $id)
    {
        $requestData = $request->only(['name', 'link']);
        $validator = Validator::make($requestData, [
            'name' => 'nullable|min:2',
            'link' => 'nullable|min:1'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('menus')->where('id', $id);
        if ($data->count() == 0) {
            $insert = DB::table('menus')->insertGetId($requestData);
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
