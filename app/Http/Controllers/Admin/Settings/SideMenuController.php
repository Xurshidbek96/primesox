<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SideMenuController extends Controller
{
    /**
     * SideMenu show all
     */
    public function getShow()
    {
        $data = DB::table('side_menus')->limit(100)->get();

        return $this->checkData($data);
    }


    /**
     * Side Menu update using {id} or created side menu
     */
    public function postUpdate(Request $request, $id=null)
    {
        $requestData = $request->only(['title_ru', 'title_en', 'link']);
        $validator = Validator::make($requestData, [
            'title_ru' => 'required|min:2',
            'title_en' => 'required|min:2',
            'link' => 'required|min:10'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('side_menus')->where('id', $id);
        if ($data->count() == 0) {
            $dataExists = DB::table('side_menus')
                ->where('title_ru', $request->title_ru)
                ->where('title_en', $request->title_en)
                ->where('link', $request->link);
            if ($dataExists->count() !== 0) {
                $response['status'] = false;
                $response['message'] = "Already side menu!";
                return response()->json($response);
            }
            $insert = DB::table('side_menus')->insertGetId($requestData);
            if (!$insert) {
                $response['status'] = false;
                $response['message'] = "Create error!";
                return response()->json($response);
            }
            $response['status'] = true;
            $response['message'] = "Create success!";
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
     * SideMenu delete using {id}
     */
    public function postDelete($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:side_menus,id'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('side_menus')->where('id', $id);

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
