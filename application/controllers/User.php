<?php
    class User extends MY_Controller{
        function __construct() {
            parent::__construct();
            $method =  $this->router->fetch_method();
            $allowed = array('login', 'login_check', 'login_data_check');
            if(!in_array($method, $allowed)){
                $this->login_check();
            }
        }
        public function login_check(){
            if (!$this->session->userdata('user_cookie') || !$this->session->userdata('user_id')) {
                return redirect(base_url('login'));
            }
        }
        public function login(){
           $this->load->view('frontend/user/login');
        }
        public function login_data_check(){
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $user_type = 'user'; 
            $device_type = 'web';
            $login_data = $this->api_read_lib->login($email, $password, $user_type, $device_type);
            if(!empty($login_data['get_data']['data'])){
                $this->session->set_userdata('user_id', $login_data['get_data']['data']['id']);
                $this->session->set_userdata('user_data', $login_data['get_data']['data']);
                $this->session->set_userdata('user_cookie', $login_data['cookies']);
            }
            return redirect(base_url('my-account'));
        }
        public function checkout(){
            $user_profile = $this->session->userdata('user_data');
            $user_cookie = $this->session->userdata('user_cookie')[6];
            $user_address = $this->api_read_lib->get_user_address($user_cookie);
            $user_address_decode = json_decode($user_address,true);
            if($user_address_decode['response'] == "401"){
                $this->cookies_expire();
            }else{
                $data['data'] = array('address' => $user_address);
                $this->load->view('frontend/checkout/index', $data);
            }
        }
        public function my_account(){
            $user_profile = $this->session->userdata('user_data');
            $user_cookie = $this->session->userdata('user_cookie')[6];
            $user_address = $this->api_read_lib->get_user_address($user_cookie);
            $user_address_decode = json_decode($user_address,true);
            if($user_address_decode['response'] == "401"){
                $this->cookies_expire();
            }else{
                $data['data'] = array('user_profile' => $user_profile, 'user_address' => $user_address);
                $this->load->view('frontend/user/my_account', $data);
            }
        }
         public function logout(){
            $this->session->unset_userdata('user_id');
            $this->session->unset_userdata('user_data');
            $this->session->unset_userdata('user_cookie');
            return redirect(base_url());
        }
        public function place_order(){
            $this->cart->destroy();
            return redirect(base_url());
        }
        public function cookies_expire(){
            $this->session->unset_userdata('user_id');
            $this->session->unset_userdata('user_data');
            $this->session->unset_userdata('user_cookie');
            return redirect(base_url('login'));
        }
    }
?>