<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SocialMediaController extends Controller
{
    /**
     * Social Media show using {id}
     */
    public function getShow($id)
    {
        $data = DB::table('social_medias')->where('id', $id)->first();

        return $this->checkData($data);
    }


    /**
     * Social Media update using {id}
     */
    public function postUpdate(Request $request, $id)
    {
        $requestData = $request->only(['youtube', 'telegram', 'vk', 'twitter', 'tiktok', 'facebook', 'yandex_dzen']);
        $validator = Validator::make($requestData, [
            'youtube' => 'nullable|min:10|max:64',
            'telegram' => 'nullable|min:10|max:64',
            'vk' => 'nullable|min:10|max:64',
            'twitter' => 'nullable|min:10|max:64',
            'tiktok' => 'nullable|min:10|max:64',
            'facebook' => 'nullable|min:10|max:64',
            'yandex_dzen' => 'nullable|min:10|max:64'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $data = DB::table('social_medias')->where('id', $id);
        if ($data->count() == 0) {
            $insert = DB::table('social_medias')->insertGetId($requestData);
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
