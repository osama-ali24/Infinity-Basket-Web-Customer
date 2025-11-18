<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Test extends MY_Controller {
    public function index(){
        // $get_popular_product_from_api = $this->api_read_lib->product_get_api()['data']['popularProducts'];
        // $get_popular_product_from_api = $this->api_read_lib->all_product()['data']['popularProducts'];
        // $get_product_by_category = $this->api_read_lib->get_product_by_category($categoryId = null, $merchantId = null);
        // $get_outlet_by_lat_long = $this->api_read_lib->get_outlet_by_lat_long($lat = null, $long = null);
        // $get_popular_products_by_outlet = $this->api_read_lib->get_popular_products_by_outlet('33.68', '73.04');
        $get_search_products = $this->api_read_lib->get_search_products();
        // $get_all_products = $this->api_read_lib->all_product();
        // $collection = collect($get_all_products['data']['popularProducts']);
        // $item = $collection->where('_id', 5);
        // echo "<pre>";
        // print_r($get_all_products['data']['popularProducts']);
        foreach($get_search_products['data']['popularProducts'] as $data){
            if($data['_id'] == '6268f75b04888152e389aafa') {
                echo "<pre>";
                print_r($data);
            }
        }
    }
    public function session(){
        echo "<pre>";
        print_r($this->session->userdata());
    }
    public function logout(){
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('user_data');
        $this->session->unset_userdata('user_cookie');
    }
    public function cookie(){
        echo "<pre>";
        print_r($this->input->cookie());
    }
}
?>