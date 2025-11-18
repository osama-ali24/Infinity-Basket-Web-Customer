<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends MY_Controller {
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
		// function __construct() {
		// 	parent::__construct();
		// 	$method=  $this->router->fetch_method();
		// 	$allowed=array('index');
		// 	if(!in_array($method,$allowed)){
		// 		$this->login_check();
		// 	}
		// }
	public function index(){
		$this->load->view('frontend/home');
	}
	public function product_listing(){
		if($this->input->post('categoryId')){
			$get_products = $this->api_read_lib->get_product_by_category($this->input->post('categoryId'))['data']['productsFound'];
		}else{
			$get_products = $this->api_read_lib->all_product_100()['data']['popularProducts'];
		}
		$data['data'] = array('products' => $get_products,'get_all_category' => $this->api_read_lib->product_get_api()['data']['categories']);
		// echo "<pre>";
		// print_r($data['data']['get_all_category']['data']['categories']);exit;
		$this->load->view('frontend/products/products', $data);
	}
}
