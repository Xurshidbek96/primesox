<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CasesController extends Controller
{
    /**
     * Cases show all
     */
    public function getShow()
    {
        $data = DB::table('cases')->limit(100)->get();

        return $this->checkData($data);
    }


    /**
     * Cases update using {id}
     */
    public function postUpdate(Request $request, $id = null)
    {
        $requestData = $request->only(['title_ru', 'title_en', 'link', 'icon']);
        $validator = Validator::make($requestData, [
            'title_ru' => 'required|min:2|max:100',
            'title_en' => 'required|min:2|max:100',
            'link' => 'required|min:10|max:200',
            'icon' => 'nullable|file|max:2048',
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('cases')->where('id', $id);

        if ($data->count() == 0) {
            $dataExists = DB::table('cases')
                ->where('title_ru', $request->title_ru)
                ->where('title_en', $request->title_en)
                ->where('link', $request->link);
            if ($dataExists->count() !== 0) {
                $response['status'] = false;
                $response['message'] = "Already case!";
                return response()->json($response);
            }
            if ($request->hasFile('icon')) {
                $requestData['icon'] = $this->upload_file('icon', 'files/settings');
            }
            $insert = DB::table('cases')->insertGetId($requestData);
            if (!$insert) {
                $response['status'] = false;
                $response['message'] = "Update error!";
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
        if ($request->hasFile('icon')) {
            $requestData['icon'] = $this->upload_file('icon', 'files/settings');
        }
        $update = $data->update($requestData);
        if (!$update) {
            $response['status'] = false;
            $response['message'] = "Update error!";
            return response()->json($response);
        }
        if ($request->hasFile('icon')) {
            $dataGet = $data->first();
            $this->unlink_file('/files/settings/', $dataGet->icon);
        }
        return $this->checkData($update);
    }


    /**
     * Case delete using {id}
     */
    public function postDelete($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:cases,id'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('cases')->where('id', $id);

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
