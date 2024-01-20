<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SeoController extends Controller
{
    /**
     * Seo show using {id}
     */
    public function getShow($id)
    {
        $data = DB::table('seo')->where('id',$id)->first();

        return $this->checkData($data);
    }


    /**
     * Seo update using {id}
     */
    public function postUpdate(Request $request, $id=null)
    {
        $requestData = $request->only(['title_ru', 'title_en', 'keywords', 'description_ru', 'description_en']);
        $validator = Validator::make($requestData, [
            'title_ru' => 'nullable|min:2|max:100',
            'title_en' => 'nullable|min:2|max:100',
            'keywords' => 'nullable|min:2|max:200',
            'description_ru' => 'nullable|min:1|max:200',
            'description_en' => 'nullable|min:1|max:200'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('seo')->where('id', $id);
        if ($data->count() == 0) {
            $response['status'] = false;
            $response['message'] = "Seo not found!";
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
