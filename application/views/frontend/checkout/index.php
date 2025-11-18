<?php $this->load->view('template/header')?>
<main class="site-content site-content--checkout">
    <section class="pagetitle-section">
        <h2 class="text-primary py-2 text-uppercase text-center fw-bold position-relative font-alter">Checkout</h2>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center position-relative">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fw-semibold"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item fw-semibold active" aria-current="page"><span class="text-dark bg-secondary px-2 py-1 border-radius-sm ms-1">Checkout</span></li>
            </ol>
        </nav>
    </section>
    <section class="section--py">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-8 mb-5 mb-lg-0 pe-lg-5">
                    <div class="checkout-steps mx-4 mx-sm-0">
                        <div class="checkout-step__header d-flex justify-content-between position-relative" data-stepcompleted="2">
                            <div class="checkout-step active">
                                <span class="text-xs checkout-step__heading-prefix">Login</span>
                                <span class="checkout-step__step-count">1</span>
                            </div>
                            <div class="checkout-step active">
                                <span class="text-xs checkout-step__heading-prefix">Add Address</span>
                                <span class="checkout-step__step-count">2</span>
                            </div>
                            <div class="checkout-step">
                                <span class="text-xs checkout-step__heading-prefix">Payment</span>
                                <span class="checkout-step__step-count">3</span>
                            </div>
                        </div>
                        <div class="checkout-step__content mt-4">
                            <ul class="d-flex delivery-tab align-items-center mb-4">
                                <a href="#" data-target="pickup" class="btn btn-primary me-3 text-uppercase fw-semibold">Pickup</a>
                                <a href="#" data-target="delivery" class="text-uppercase fw-semibold">Delivery</a>
                            </ul>
                            <div class="address-container d-none">
                                <ul class="address-saved-list row pb-2">
                                    <?php $user_address =  json_decode($data['address'], true)['data']['addresses'];?>
                                    <?php foreach($user_address as $address):?>
                                        <li class="address-saved-list__item col-12 col-sm-6 col-xl-6 <?php if($address['isSelected'] >0){echo "selected";}?>">
                                            <div class="p-4 bg--light border-radius-sm border border-1">
                                                <p class="text-xs text-dark m-0 p-2"><?php echo $address['description'].' Lat :'.$address['lat'].' Long: '.$address['long'];?></p>
                                                <a href="javascript:void(0)" class="address-saved-list__item--select-btn"><i class="bi bi-check-circle-fill"></i></a>
                                            </div>
                                        </li>
                                    <?php endforeach;?>
                                    <div class="col-12 col-sm-6 col-xl-4 mt-3 mt-sm-0 text-center text-sm-start">
                                        <a href="javascript:void(0)" class="d-inline-block w-auto address-container__btn--add-adress fw-bold text-decoration-underline" role="button">Add Address<span class="ms-1"><i class="bi bi-plus"></i></span></a>
                                    </div>
                                </ul>
                                <form action="#" class="add-address-form form bg-light p-3 p-lg-4 border-radius-lg mt-4" id="addAddressForm">
                                    <div class="row">
                                        <div class="form__field col-12">
                                            <label class="fw-semibold mb-2 text-sm ms-3">Address<span class="text-danger">*</span></label>
                                            <input type="text" class="form__input" name="aa_address" required>
                                        </div>
                                        <div class="form__field col-12">
                                            <label class="fw-semibold mb-2 text-sm ms-3">Door / Flat No.<span class="text-danger">*</span></label>
                                            <input type="text" class="form__input" name="aa_door" required>
                                        </div>
                                        <div class="form__field col-6">
                                            <label class="fw-semibold mb-2 text-sm ms-3">City<span class="text-danger">*</span></label>
                                            <input type="text" class="form__input" name="aa_city" required>
                                        </div>
                                        <div class="form__field col-6">
                                            <label class="fw-semibold mb-2 text-sm ms-3">Pin Code<span class="text-danger">*</span></label>
                                            <input type="text" class="form__input" name="aa_pin" required>
                                        </div>
                                        <div class="form__field col-12">
                                            <label class="fw-semibold mb-2 text-sm ms-3">State<span class="text-danger">*</span></label>
                                            <input type="text" class="form__input" value="West Bengal" name="aa_state" required>
                                        </div>
                                        <div class="col-12 mt-2 d-flex justify-content-end align-items-center">
                                            <a href="javascript:void(0)" class="add-address-form__btn--cancel-address fw-medium text-danger d-inline-block me-3">Cancel</a>
                                            <button type="submit" class="d-inline-block btn btn-primary">Save address &amp; proceed</button>
                                        </div>
                                    </div>
                                </form>
                                <div class="payment-method-container d-none">
                                    <div class="row">
                                        <div class="col-12 col-sm-6 col-lg-4">
                                            <a href="#" class="custom-checkbox shadow" selected="false" id="checkoutToCOD">
                                                <span class="custom-checkbox__icon"></span>
                                                <span class="custom-checkbox__label">Proceed With COD</span>
                                            </a>
                                        </div>
                                        <div class="col-12 col-sm-6 col-lg-4">
                                            <a href="#" class="custom-checkbox shadow" selected="false"
                                                id="checkoutToPayment">
                                                <span class="custom-checkbox__icon"></span>
                                                <span class="custom-checkbox__label">Proceed To Payment</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="payment-method-container mb-3">
                            <label class="me-3"><input type="radio" name="payment_process" value="cod" checked><span class="ps-2">Cash on Delivery</span></label>
                            <label><input type="radio" name="payment_process" value="card"><span class="ps-2">Card Payment</span></label>
                        </div>
                        <div class="pt-1 mb-4">
                            <a href="#" class="btn--open-payment-gateway d-inline-flex border px-3 py-2 justify-content-between text-muted align-items-center disabled">
                                <i class="fa-solid fa-credit-card"></i>
                                <span class="ms-4">Plese add payment menthod</span>
                            </a>
                        </div>
                        <div>
                            <a href="<?php echo base_url('place-order')?>" class="btn btn-secondary btn--place-order">Place Order</a>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4 p-sm-0 px-lg-3">
                    <div class="order-summary border border-1 border-radius-lg">
                        <h5 class="text-dark order-summary__heading mb-4 fw--semibold">Order Summary</h5>
                        <ul class="order-summary__product-preview-container mt-1">
                            <?php foreach($this->cart->contents() as $session_data):?>
                                <li class="product-preview row">
                                    <div class="col-2 p-0">
                                        <a href="<?php echo base_url('product/'.$session_data['id'])?>" class="product-preview--link d-inline-block">
                                            <img src="<?php echo $session_data['img']?>" alt="<?php echo strtolower($session_data['name'])?>" width="40" />
                                        </a>
                                    </div>
                                    <div class="col-7 p-0">
                                        <p class="text-dark text--sm">
                                            <span class="product-preview__title"><?php echo strtolower($session_data['name'])?></span>
                                            <span class="product-preview__added-count-value text--para">x <?php echo $session_data['qty']?></span>
                                        </p>
                                    </div>
                                    <div class="col-3 text-end p-0">
                                        <h6 class="text--primary m-0 fw--semibold">RS: <?php echo $session_data['price'] * $session_data['qty']?></h6>
                                    </div>
                                </li>
                            <?php endforeach;?>
                        </ul>
                        <div class="coupan-code-input-container position-relative mb-3">
                            <input type="text" name="coupancode" class="rounded-pill" id="applyCoupanCode" placeholder="Apply coupan code here..." />
                            <img src="assets/images/discount-icon.png" alt="coupan-icon" width="24" />
                        </div>
                        <div class="order-summary__total-container d-flex justify-content-between align-items-center mb-0 bg-primary">
                            <p class="h5 text-white m-0 fw-bold">Total</p>
                            <h5 class="h5 text-white m-0 fw-bold">RS: <?php echo $this->cart->total()?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->load->view('template/footer')?>
<script>
    $(document).ready(function(){
        var deliveryNavTab = $('.delivery-tab a');
        var paymentInputs = $('.payment-method-container input');
        deliveryNavTab.on('click', function(e) {
            e.preventDefault();
            $('.delivery-tab a').removeClass('btn btn-primary');
            $(this).addClass('btn btn-primary');
            if($(this).attr('data-target') == 'delivery') {
            $('.address-container').removeClass('d-none');
            }
            else {
            $('.address-container').addClass('d-none');
            }
        })
        paymentInputs.on('change', function() {
            if($(this).val() == 'card') {
            $('.btn--open-payment-gateway').removeClass('disabled text-muted').addClass('text-primary');
            }
            else {
            $('.btn--open-payment-gateway').addClass('disabled text-muted').removeClass('text-primary');
            }
        })
    })
</script>
<style>
    .disabled {
        pointer-events: none;
    }
    input[type="radio"],
    input[type="checkbox"] {
        accent-color: #006D7F;
    }
</style>