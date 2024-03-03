<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BuyProxyController extends Controller
{
    /**
     * Packages list
     * dinamic, static, mobile
     */
    public function getListPackages($type)
    {
        $validator = Validator::make(['type' => $type], [
            'type' => 'required|in:dinamic,static,mobile'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $proxy = new ProxyController;
        switch ($type) {
            case "dinamic":
                $list = $proxy->postPackageKey()['result']['data'] ?? [];
                break;
            case "static":
                $list = $proxy->postStaticPackageKey()['result']['data'] ?? [];
                break;
            case "mobile":
                $list = [];
                break;
        }
        $list = array_map(function ($element) {
            $element['status'] = true;
            return $element;
        }, $list);

        return response()->json(['status' => true, 'data' => $list]);
    }


    /**
     * Countries list
     * dinamic, static, mobile
     */
    public function getListCountries($type)
    {
        $validator = Validator::make(['type' => $type], [
            'type' => 'required|in:dinamic,static,mobile'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $proxy = new ProxyController;
        switch ($type) {
            case "dinamic":
                $list = $proxy->postCountryList()['result']['data'] ?? [];
                break;
            case "static":
                $list = $proxy->postStaticCountryList()['result']['data'] ?? [];
                break;
            case "mobile":
                $list = [];
                break;
        }
        return response()->json(['status' => true, 'data' => $list]);
    }


    /**
     * Regions list 
     * dinamic
     */
    public function getListRegions($country_code)
    {
        $validator = Validator::make(['country_code' => $country_code], [
            'country_code' => 'required|min:2|max:4'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $proxy = new ProxyController;
        $list = $proxy->postRegionsList($country_code)['result']['data'] ?? [];
        return response()->json(['status' => true, 'data' => $list]);
    }


    /**
     * Cities list 
     * dinamic
     */
    public function getListCities($country_code, $region_name)
    {
        $validator = Validator::make(['country_code' => $country_code, 'region_name' => $region_name], [
            'country_code' => 'required|min:2|max:4',
            'region_name' => 'required|min:2|max:64'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $proxy = new ProxyController;
        $list = $proxy->postCitiesList($country_code, $region_name)['result']['data'] ?? [];
        return response()->json(['status' => true, 'data' => $list]);
    }


    /**
     * Get list 
     * dinamic
     */
    public function getLists($package_key)
    {
        $validator = Validator::make(['package_key' => $package_key], [
            'package_key' => 'required|min:2|max:64'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $proxy = new ProxyController;
        $list = $proxy->postList($package_key)['result']['data'] ?? [];
        return response()->json(['status' => true, 'data' => $list]);
    }


    /**
     * Get available packages for purchase
     * dinamic
     */
    public function getBuyLists()
    {
        $proxy = new ProxyController;
        $list = $proxy->postProxyList()['result']['data'] ?? [];
        return response()->json(['status' => true, 'data' => $list]);
    }


    /**
     * Packages list
     * dinamic, static, mobile
     */
    public function getInfoPackage($type, $package_key)
    {
        $validator = Validator::make(['type' => $type, 'package_key' => $package_key], [
            'type' => 'required|in:dinamic,static,mobile',
            'package_key' => 'required|min:2|max:64'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        $proxy = new ProxyController;
        switch ($type) {
            case "dinamic":
                $list = $proxy->postInfoPackage($package_key)['result']['data'] ?? [];
                break;
            case "static":
                $list = $proxy->postStaticInfoPackage($package_key)['result']['data'] ?? [];
                break;
            case "mobile":
                $list = [];
                break;
        }
        if (isset($list['traffic'])) {
            $limit = $list['traffic']['limit'];
            $used = $list['traffic']['usage'];
            $percent = 0;
            if ($used !== 0)
                $percent = round($limit / $used * 100);
            $list['traffic']['percent'] = 72;//$percent;
        }
        return response()->json(['status' => true, 'data' => $list]);
    }


    public function postBuy(Request $request)
    {
        $requestData = $request->only(['type', 'package_key', 'list_name', 'list_login', 'country_code', 'region_name', 'city']);
        $validator = Validator::make($requestData, [
            'type' => 'required|in:dinamic,static',
            'package_key' => 'required|min:2|max:64',
            'list_name' => 'required|min:2|max:64',
            'list_login' => 'required|min:2|max:64',
            'country_code' => 'required|min:2|max:4',
            'region_name' => 'required|min:2|max:64',
            'city' => 'required|min:2|max:64'
        ]);
        if ($validator->fails()) {
            if (!empty($validator->errors())) {
                $response['status'] = false;
                $response['data'] = $validator->errors();
                return response()->json($response);
            }
        }
        //proxy buy apis
        $proxy = new ProxyController;
        $type = $request->type;
        if ($type == "dinamic") {
            $result = $proxy->postCreateProxy([
                'type' => $request->type,
                'package_key' => $request->package_key,
                'list_name' => $request->list_name,
                'list_login' => $request->list_login,
                'country_code' => $request->country_code,
                'region_name' => $request->region_name,
                'city' => $request->city
            ]);
        } elseif ($type == "static") {
            $result = $proxy->postStaticCreateProxy([
                'type' => $request->type,
                'package_key' => $request->package_key,
                'list_name' => $request->list_name,
                'list_login' => $request->list_login,
                'country_code' => $request->country_code,
                'region_name' => $request->region_name,
                'city' => $request->city
            ]);
        } else {
            //mobile logic
        }
        if ($result['result']['status'] !== 200) {
            $response['status'] = false;
            $response['message'] = $result['result']['message'];
            $response['data'] = [];
            return response()->json($response);
        }
        //response
        $response['status'] = true;
        $response['data'] = $result['result']['data'];
        return response()->json($response);
    }

    public function getMyOrders()
    {
        $orders = DB::table('my_orders')
            ->join('plans', 'my_orders.plan_id', '=', 'plans.id')
            ->select('my_orders.id', 'plans.name_ru', 'plans.name_en', 'plans.price_month', 'plans.price_traffic', 'plans.traffic', 'plans.port', 'plans.type', 'plans.color_frame', 'plans.show', 'plans.created_at', 'plans.updated_at', )
            ->where('my_orders.user_id', Auth::User()->id)
            ->limit(100)
            ->get();

        return response()->json(['status' => true, 'data' => $orders], 200);
    }

    public function postBuyPlan(Request $request)
    {
        $validator = Validator::make($request->only(['plan_id']), [
            'plan_id' => 'required|numeric|exists:plans,id'
        ]);

        if ($validator->fails())
            return response()->json(['status' => false, 'errors' => $validator->errors()]);

        $insert = DB::table('my_orders')->insertGetId([
            'user_id' => Auth::user()->id,
            'plan_id' => $request->plan_id
        ]);

        if (!$insert)
            return response()->json(['status' => false, 'errors' => ["Purchase error!"]]);

        return response()->json(['status' => true, 'data' => ['order_id' => $insert]]);
    }

    public function getProxyFormat()
    {
        $proxy = new ProxyController;
        return response()->json(['status' => true, 'data' => ['order_id' => $proxy->getProxyFormat()]]);
    }
}
