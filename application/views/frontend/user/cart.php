<?php $this->load->view('template/header') ?>

<main class="site-content site-content--cart">
    <section class="pagetitle-section">
        <h2 class="text-primary py-2 text-uppercase text-center fw-bold position-relative font-alter">Cart</h2>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center position-relative">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fw-semibold"><a href="<?php echo base_url()?>">Home</a></li>
                <li class="breadcrumb-item fw-semibold active" aria-current="page"><span class="text-dark bg-secondary px-2 py-1 border-radius-sm ms-1">Cart</span></li>
            </ol>
        </nav>
    </section>

    <section class="section--py">
        <div class="container">
            <?php if($this->cart->total_items() > 0):?>
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-8 col-xxl-8 pe-lg-4">
                        <div class="table-responsive">
                            <table class="table cart-data-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Subtotal</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($this->cart->contents() as $session_data):?>
                                        <tr class="cart-data-table__row">
                                            <td>
                                                <a href="<?php echo base_url('product/'.$session_data['id'])?>" class="d-flex align-items-center cart-data-table__product">
                                                    <span class="cart-data-table__product-image me-3">
                                                        <img src="<?php echo $session_data['img']?>" alt="<?php echo $session_data['name']?>" />
                                                    </span>
                                                    <span class="cart-data-table__product-title fw-bold"><?php echo $session_data['name']?></span>
                                                </a>
                                            </td>
                                            <td class="text-dark fw-bold">RS: <?php echo $session_data['price']?></td>
                                            <td>
                                                <?php echo $session_data['qty']?>
                                            </td>
                                            <td class="text-dark fw-bold">RS: <?php echo $session_data['qty'] * $session_data['price']?></td>
                                            <td>
                                                <a href="<?php echo base_url('cart/remove_cart/'.$session_data['rowid'])?>" class="cart-data-table__button--remove-row"><i class="bi bi-x-lg"></i></a>
                                            </td>
                                        </tr>
                                        <?php $total_amount[] = $session_data['subtotal'];?>
                                        <?php $total_amount_mrp[] = $session_data['mrp'] * $session_data['qty'];?>
                                    <?php endforeach;?> 
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="<?php echo base_url('products')?>" class="btn btn-secondary text-nowrap">Continue Shopping</a>
                            <a href="<?php echo base_url('cart/destroy_cart')?>" class="cart-data-table__button--clear-total-items ms-3 text-uppercase">
                                <span><i class="bi bi-x-lg"></i></span>
                                <span>Clear</span>
                            </a>
                        </div>

                    </div>
                    <div class="col-12 col-md-12 col-lg-4 col-xxl-4 mt-5 mt-lg-0 ps-lg-4">
                        <div class="cart-summary border border-1 rounded p-3">
                            <div class="cart-summary__subtotal-container px-1 py-2 d-flex justify-content-between">
                                <p class="text-dark fw-semibold">Subtotal</p>
                                <p class="text-primary fw-semibold h5"><span class="subtotal-currency">RS: </span><span class="subtotal-value"><?php echo $product_amount_mrp = array_sum($total_amount_mrp)?></span></p>
                            </div>
                            <div class="cart-summary__subtotal-container cart-summary__subtotal-container--including-tax px-1 py-2 d-flex justify-content-between">
                                <p class="text-dark fw-semibold">Shipping Chargs</p>
                                <p class="text-primary fw-semibold h5"><span class="subtotal-taxmeta bg-secondary text-dark px-2 py-1 rounded text-xs me-2">Flat Rate</span><span class="subtotal-currency">RS: </span><span class="subtotal-value">0</span></p>
                            </div>
                            <div class="cart-summary__total-container px-1 pt-2 pb-4 d-flex justify-content-between">
                                <p class="text-dark h5 fw-semibold">Total</p>
                                <p class="text-primary fw-semibold h5"><span class="subtotal-currency">RS: </span><span class="subtotal-value"><?php echo $product_amount_mrp = array_sum($total_amount_mrp)?></span></p>
                            </div>
                            <div class="cart-summary__cta-button-container">
                                <a href="<?php echo base_url('checkout')?>" class="d-block w-100 btn btn-primary text-center order-summary__button--checkout">Proceed to Checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else:?>
                <div class="row text-center justify-content-center">
                    <div class="col-12 col-md-6 col-lg-4">
                        <img src="<?php echo base_url()?>assets/images/empty-cart-illustration.svg" alt="Empty Cart" class="d-inline-block">
                        <h6 class="text-center text-danger font-alter mt-4">No item has been added to the cart.</h6>
                    </div>
                </div>
            <?php endif;?>
        </div>
    </section>
</main>

<?php $this->load->view('template/footer') ?>