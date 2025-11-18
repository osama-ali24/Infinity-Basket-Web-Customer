<?php
    function product_get_api(){
        $api_url_run = curl_init();
        // $api_url = "https://api.myinfinitybasket.com/api/v1/en/user/fetch/merchant/my_infinity_basket_1651041000017/details/web";
        $api_url = "https://api.myinfinitybasket.com/api/v1/en/user/fetch/merchant/my_infinity_basket_1651041000017/details/web";
        curl_setopt($api_url_run, CURLOPT_URL, $api_url);
        curl_setopt($api_url_run, CURLOPT_RETURNTRANSFER,true);
        $result = curl_exec($api_url_run);
        curl_close($api_url_run);
        $api_result_decode = json_decode($result, true);
        return $api_result_decode;
    }
    
    // echo "<pre>";
    // print_r($api_result_decode);exit();
?>