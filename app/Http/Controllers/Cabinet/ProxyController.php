<?php

namespace App\Http\Controllers\Cabinet;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ProxyController extends Controller
{
    public function requestApi($apiUrl, $jsonData, $methodType = 'POST')
    {
        if (!is_array($jsonData))
            return false;

        $curl = curl_init();
        $API_KEY = env('PROXY_SERVICE_API_KEY', '8atjBcFKDwvTZCiV');
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $methodType,
                CURLOPT_POSTFIELDS => json_encode($jsonData),
                CURLOPT_HTTPHEADER => array(
                    'api-key: ' . $API_KEY,
                    'Content-Type: application/json'
                ),
            )
        );

        $response = curl_exec($curl);

        curl_close($curl);

        if (curl_error($curl))
            return false;

        return json_decode($response, true);
    }

    /**
     * /////////////////
     *  Dinamik
     * /////////////////
     * 
     * Создать прокси лист
     * */
    public function postCreateProxy($data)
    {
        $response = $this->requestApi('https://proxyma.io/api/create/proxy', $data);

        return $response;
    }


    /**
     * Получить ключ пакета
     * */
    public function postPackageKey()
    {
        $response = $this->requestApi('https://proxyma.io/api/get/packages', [], "GET");

        return $response;
    }


    /**
     * Получить список стран
     * */
    public function postCountryList()
    {
        $response = $this->requestApi('https://proxyma.io/api/get/countries', [], "GET");

        return $response;
    }


    /**
     * Получить список регионов
     * */
    public function postRegionsList($country_code)
    {
        $response = $this->requestApi('https://proxyma.io/api/get/regions', ['country_code' => $country_code], "GET");

        return $response;
    }


    /**
     * Получить список городов
     * */
    public function postCitiesList($country_code, $region_name)
    {
        $response = $this->requestApi('https://proxyma.io/api/get/cities', ['country_code' => $country_code, 'region_name' => $region_name], "GET");

        return $response;
    }


    /**
     * Получить список листов
     * */
    public function postList($package_key)
    {
        $response = $this->requestApi('https://proxyma.io/api/get/lists', ['packagekey' => $package_key], "GET");

        return $response;
    }


    /**
     * Получить прокси список
     * */
    public function postProxyList()
    {
        $response = $this->requestApi('https://proxyma.io/api/get/proxy', [], "GET");

        return $response;
    }


    /**
     * Получить доступные пакеты для покупки
     * */
    public function postCheckProxyList($data)
    {
        $response = $this->requestApi('https://proxyma.io/api/buy/packages/list', [], "GET");

        return $response;
    }


    /**
     * Покупка пакета
     * */
    public function postBuyProxy($data)
    {
        $response = $this->requestApi('https://proxyma.io/api/buy/package', [], "GET");

        return $response;
    }


    /**
     * Информация о пакете, лимиты трафика
     * */
    public function postInfoPackage($package_key)
    {

        $response = $this->requestApi('https://proxyma.io/api/info/package/' . $package_key, [], "GET");

        return $response;
    }


    /**
     * Получение адреса API TOOLS
     * */
    public function postToolPackage($package_key)
    {
        $response = $this->requestApi('https://proxyma.io/api/get/api_tools/' . $package_key, [], "GET");

        return $response;
    }


    /**
     * Информация о балансе
     * */
    public function postBalance($package_key)
    {
        $response = $this->requestApi('https://proxyma.io/api/get/balance', [], "GET");

        return $response;
    }


    /**
     * /////////////////
     *  Static
     * /////////////////
     * 
     * Создать прокси лист
     * */
    public function postStaticCreateProxy($data)
    {
        $response = $this->requestApi('https://proxyma.io/api/static/create/proxy', $data);

        return $response;
    }


    /**
     * Получить ключ пакета
     * */
    public function postStaticPackageKey()
    {
        $response = $this->requestApi('https://proxyma.io/api/static/get/packages', [], "GET");

        return $response;
    }


    /**
     * Получить список стран
     * */
    public function postStaticCountryList()
    {
        $response = $this->requestApi('https://proxyma.io/api/static/get/countries', [], "GET");

        return $response;
    }


    /**
     * Получить список листов
     * */
    public function postStaticList($data)
    {
        $response = $this->requestApi('https://proxyma.io/api/static/get/lists', [], "GET");

        return $response;
    }


    /**
     * Получить прокси список
     * */
    public function postStaticProxyList($data)
    {
        $response = $this->requestApi('https://proxyma.io/api/static/get/proxy', [], "GET");

        return $response;
    }


    /**
     * Информация о пакете, лимиты трафика
     * */
    public function postStaticInfoPackage($package_key)
    {
        $response = $this->requestApi('https://proxyma.io/api/static/info/package/' . $package_key, [], "GET");

        return $response;
    }


    public function getProxyFormat()
    {
        return [
            "login:password@host:port",
            "host,port,login,password",
            "http://login:password@host:port",
            "socks5://login:password@host:port",
            "login:password:host:port",
            "host:port:login:password"
        ];
    }

}
