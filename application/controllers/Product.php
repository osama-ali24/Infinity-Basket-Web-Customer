<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Product extends MY_Controller {
    public function product_details(){
        $product_unique_id = $this->uri->segment(2);
        //$data['data'] = array('product_details' => $this->api_read_lib->get_product_details_by_alies($product_unique_id));
        $data['data'] = array('product_details' => $this->api_read_lib->get_product_details_by_alies($product_unique_id));
        // echo "<pre>";
        // print_r($data['data']['product_details']['data']['productFound']);exit();
        $this->load->view('frontend/products/product_details', $data);
    }
    public function product_by_category(){
        $category_id = $this->uri->segment(2); 
        $data['data'] = array('get_product_by_category' => $this->api_read_lib->get_product_by_category($category_id));
        $this->load->view('frontend/category/categories', $data);
    }
    public function search_product(){
        $product_name = str_replace(' ', '%20', $this->input->post('product_name'));;
        $data['data'] = array('search_product' => $this->api_read_lib->get_search_products($product_name)['data']['popularProducts']);
        // echo "<pre>";
        // print_r($data);exit();
        $this->load->view('frontend/products/search_product', $data);
    }
}
?>