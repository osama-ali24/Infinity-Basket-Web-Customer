<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paypal extends MY_Controller {

    function  __construct() {
        parent::__construct();
        $this->load->library('paypal_lib');
        //$this->load->model('product');
        $this->load->database();
    }

    public function index(){
        $data = array();
        //get products inforamtion from database table
        $data['products'] = $this->Paypal_model->getRows();
        //load view and pass the products information to view
        $this->load->view('products/index', $data);
    }

    public function buyProduct(){
        $data['user_id'] = $this->input->post('user_id');
        $tax_amount = $this->input->post('tax');
        // $data['product_id'] = $this->input->post('product_id');
        // $data['img'] = $this->input->post('product_img');
        // $get_product_details = $this->User_model->get_product_details_by_id($this->input->post('product_id'));
        // $data['total_price'] = $get_product_details[0]['selling_price']+$data['tax'];

        $returnURL = base_url().'home/checkout_complete'; //payment success url
        $cancelURL = base_url().'paypal/cancel'; //payment cancel url
        $notifyURL = base_url().'paypal/ipn'; //ipn url

        $product = $this->Paypal_model->getProductById($this->input->post('product_id'));
        // echo "<pre>";
        // print_r($product);exit();
        $userID = 1; //current user id
        $logo = base_url().'Your_logo_url';
        $this->paypal_lib->add_field('return', $returnURL);
        $this->paypal_lib->add_field('cancel_return', $cancelURL);
        $this->paypal_lib->add_field('notify_url', $notifyURL);
        $this->paypal_lib->add_field('item_name', $product[0]['name']);
        $this->paypal_lib->add_field('custom', $userID);
        $this->paypal_lib->add_field('item_number',  $product[0]['id']);
        $this->paypal_lib->add_field('amount',  $product[0]['selling_price'] + $tax_amount);        
        $this->paypal_lib->image($logo);
        $this->paypal_lib->paypal_auto_form();
    }

    public function success(){
        //get the transaction data
        $paypalInfo = $this->input->get();
        $data['item_number'] = $paypalInfo['item_number']; 
        $data['txn_id'] = $paypalInfo["tx"];
        $data['payment_amt'] = $paypalInfo["amt"];
        $data['currency_code'] = $paypalInfo["cc"];
        $data['status'] = $paypalInfo["st"];
        $this->load->view('paypal/success', $data);
    }

    public function cancel(){
        $this->load->view('paypal/cancel');
    }

    public function ipn(){
        $paypalInfo = $this->input->post();
        $data['user_id'] = $paypalInfo['custom'];
        $data['product_id'] = $paypalInfo["item_number"];
        $data['txn_id'] = $paypalInfo["txn_id"];
        $data['payment_gross'] = $paypalInfo["mc_gross"];
        $data['currency_code'] = $paypalInfo["mc_currency"];
        $data['payer_email'] = $paypalInfo["payer_email"];
        $data['payment_status'] = $paypalInfo["payment_status"];
        $paypalURL = $this->paypal_lib->paypal_url;        
        $result = $this->paypal_lib->curlPost($paypalURL,$paypalInfo);
        if(preg_match("/VERIFIED/i", $result)){
            $this->product->storeTransaction($data);
        }

    }

}