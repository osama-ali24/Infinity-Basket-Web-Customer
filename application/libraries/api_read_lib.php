<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class api_read_lib
{
    public function product_get_api()
    {
        $api_url_run = curl_init();
        $api_url = "https://api.myinfinitybasket.com/api/v1/en/user/fetch/merchant/my_infinity_basket_1651041000017/details/web";
        curl_setopt($api_url_run, CURLOPT_URL, $api_url);
        curl_setopt($api_url_run, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($api_url_run);
        curl_close($api_url_run);
        $api_result_decode = json_decode($result, true);
        return $api_result_decode;
    }
    public function get_product_by_category($categoryId = null, $merchantId = "6268e2dc04888152e3899709")
    {
        $curl = curl_init();
        $fields = [
            "categoryId" => $categoryId,
            "merchantId" => $merchantId
        ];
        $fields_string = http_build_query($fields);
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.myinfinitybasket.com/api/v1/en/user/fetch/category/products",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $fields_string,
            // CURLOPT_HTTPHEADER => array(
            //   "Authorization: Bearer SECRET_KEY",
            //   "Cache-Control: no-cache",
            // ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            //echo "<pre>";
            return json_decode($response, true);
        }
    }
    public function get_outlet_by_lat_long($lat = null, $long = null)
    {
        $curl = curl_init();
        $fields = [
            "lat" => $lat,
            "long" => $long
        ];
        $fields_string = http_build_query($fields);
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.myinfinitybasket.com/api/v1/en/user/fetch/category/products",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $fields_string,
            // CURLOPT_HTTPHEADER => array(
            //   "Authorization: Bearer SECRET_KEY",
            //   "Cache-Control: no-cache",
            // ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            // echo "<pre>";
            // print_r(json_decode($response, true));
        }
    }
    public function get_popular_products_by_outlet($lat = null, $long = null)
    {
        $curl = curl_init();
        $fields = [
            "lat" => $lat,
            "long" => $long
        ];
        $fields_string = http_build_query($fields);
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.myinfinitybasket.com/api/v1/en/user/fetch/nearest-merchant",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $fields_string,
            // CURLOPT_HTTPHEADER => array(
            //   "Authorization: Bearer SECRET_KEY",
            //   "Cache-Control: no-cache",
            // ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            $get_popular_products_by_outlet = json_decode($response, true);
            return $get_popular_products_by_outlet;
        }
    }
    public function get_product_details_by_alies($product_alies = null)
    {
        $api_url_run = curl_init();
        $api_url = "https://api.myinfinitybasket.com/api/v1/en/user/fetch/product/$product_alies/details";
        curl_setopt($api_url_run, CURLOPT_URL, $api_url);
        curl_setopt($api_url_run, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($api_url_run);
        curl_close($api_url_run);
        $api_result_decode = json_decode($result, true);
        return $api_result_decode;
    }
    public function get_search_products($product_name)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.myinfinitybasket.com/api/v1/en/user/fetch/merchant/my_infinity_basket_1651041000017/details/web?categoryId=&weekDay=Wednesday&timeZone=Asia/Karachi&limit=48&offset=0&productName='.$product_name,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            // CURLOPT_HTTPHEADER => array(
            //     'Cookie: connect.sid=s%3A0a6lwAiZwS4U7ASLoAkh2euJ1tsepdM0.uBZ%2FGqU5tTRj2cUr%2BIifRo4hFzXojRvzH1RZieQfLnk'
            // ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
       return json_decode($response,true);
    }
    public function all_product()
    {
        $api_url_run = curl_init();
        $api_url = "https://api.myinfinitybasket.com/api/v1/en/user/fetch/merchant/my_infinity_basket_1651041000017/details/web?limit=9000&offset=100";
        curl_setopt($api_url_run, CURLOPT_URL, $api_url);
        curl_setopt($api_url_run, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($api_url_run);
        curl_close($api_url_run);
        $api_result_decode = json_decode($result, true);
        return $api_result_decode;
    }
    public function all_product_100()
    {
        $api_url_run = curl_init();
        $api_url = "https://api.myinfinitybasket.com/api/v1/en/user/fetch/merchant/my_infinity_basket_1651041000017/details/web?limit=100&offset=100";
        curl_setopt($api_url_run, CURLOPT_URL, $api_url);
        curl_setopt($api_url_run, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($api_url_run);
        curl_close($api_url_run);
        $api_result_decode = json_decode($result, true);
        return $api_result_decode;
    }
    public function login($email = null, $passord = null, $user_type = Null, $device_type = null)
    {
        $curl = curl_init();
        $fields = [
            "email" => $email,
            "password" => $passord,
            "userType" => $user_type,
            "deviceType" => $device_type
        ];
        $fields_string = http_build_query($fields);
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.myinfinitybasket.com/api/v1/en/login",
            CURLOPT_COOKIEFILE => "",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $fields_string,
            // CURLOPT_HTTPHEADER => array(
            //   "Authorization: Bearer SECRET_KEY",
            //   "Cache-Control: no-cache",
            // ),
        ));
        $response = curl_exec($curl);
        // print_r(json_decode($response,true)['success']);exit();
        if(json_decode($response,true)['success'] >0){
            $cookies = (function($cookielist):array{
            foreach($cookielist as $cookie_raw) {
                $chunks = explode("\t", $cookie_raw);
            }
            return $chunks;
            })(curl_getinfo($curl, CURLINFO_COOKIELIST));
            $err = curl_error($curl);
            curl_close($curl);
            if ($err) {
                echo "cURL Error #:" . $err;
            } else {
                $get_popular_products_by_outlet = json_decode($response, true);
                return array('get_data'=>$get_popular_products_by_outlet, 'cookies' => $cookies);
            }
        }else{
            $message = json_decode($response,true)['success'];
            return $message;
        }
    }
    public function get_user_address($get_cookie){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.myinfinitybasket.com/api/v1/en/user/fetch/address',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'Cookie: connect.sid='.$get_cookie
        ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }
}
