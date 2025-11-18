<?php
defined('BASEPATH') OR exit('No direct script access allowed');

    class Cart extends MY_Controller {
        public function update_add_to_cart_ci_home(){
            $data['id'] = $this->input->post('product_id');
            $get_product_lib_data = $this->api_read_lib->get_product_details_by_alies($this->input->post('product_id'));
            foreach($get_product_lib_data['data'] as $product_data) {

                if($product_data['_id'] == $this->input->post('product_id')) {
                    $data['qty'] = $this->input->post('qty') ;
                    $data['name'] = $product_data['name'];
                    $data['price'] = $product_data['price'];
                    $data['mrp'] = $product_data['discountedPrice'] + $product_data['price'];
                    $data['img'] = $product_data['image'];
                    $data['stockAvailable'] = $product_data['stockAvailable'];
                    $data['alias'] = '';
                    $this->cart->insert($data);
                }
            }           
        }

        public function remove_cart($id){
            $this->cart->remove($id);
            return redirect(base_url('cart'));
        }

        public function destroy_cart(){
            $this->cart->destroy();
            return redirect(base_url('cart'));
        }

        public function cart(){
            $this->load->view('frontend/user/cart');
        }
    }
?>