<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    /**
     * Menu show using {id}
     */
    public function getShow()
    {
        $data = DB::table('menus')->limit(100)->get();

        return $this->checkData($data);
    }


    /**
     * Menu update using {id} or created menu
     */
    public function postUpdate(Request $request, $id=null)
    {
        $requestData = $request->only(['name_ru', 'name_en', 'link']);
        $validator = Validator::make($requestData, [
            'name_ru' => 'nullable|min:2',
            'name_en' => 'nullable|min:2',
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
            $dataExists = DB::table('menus')
                ->where('name_ru', $request->name_ru)
                ->where('name_en', $request->name_en)
                ->where('link', $request->link);
            if ($dataExists->count() !== 0) {
                $response['status'] = false;
                $response['message'] = "Already menu!";
                return response()->json($response);
            }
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


    /**
     * Menu delete using {id}
     */
    public function postDelete($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:menus,id'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('menus')->where('id', $id);

        if (!$data->delete()) {
            $response['status'] = false;
            $response['message'] = "Delete error!";
            return response()->json($response);
        }

        $response['status'] = true;
        $response['message'] = "Delete success!";
        return response()->json($response);
    }
}
