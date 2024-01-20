<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UseLinksController extends Controller
{
     /**
     * Use Link show all
     */
    public function getShow()
    {
        $data = DB::table('use_links')->limit(100)->get();

        return $this->checkData($data);
    }


    /**
     * Use Links update using {id} or created use link
     */
    public function postUpdate(Request $request, $id=null)
    {
        $requestData = $request->only(['link']);
        $validator = Validator::make($requestData, [
            'link' => 'required|min:10'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('use_links')->where('id', $id);
        if ($data->count() == 0) {
            $dataExists = DB::table('use_links')
                ->where('link', $request->link);
            if ($dataExists->count() !== 0) {
                $response['status'] = false;
                $response['message'] = "Already use link!";
                return response()->json($response);
            }
            $insert = DB::table('use_links')->insertGetId($requestData);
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
     * Use Links delete using {id}
     */
    public function postDelete($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:use_links,id'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('use_links')->where('id', $id);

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
