<?php $this->load->view('template/header') ?>
<main class="site-content site-content--product-single">
    <section class="pagetitle-section">
        <h2 class="text-primary py-2 text-uppercase text-center fw-bold position-relative font-alter"><?php echo $data['product_details']['data']['productFound']['name']?></h2>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center position-relative">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fw-semibold"><a href="<?php echo base_url()?>">Home</a></li>
                <li class="breadcrumb-item fw-semibold"><a href="<?php echo base_url('products')?>">Products</a></li>
                <li class="breadcrumb-item fw-semibold active" aria-current="page"><span class="text-dark bg-secondary px-2 py-1 border-radius-sm ms-1"><?php echo $data['product_details']['data']['productFound']['name']?></span></li>
            </ol>
        </nav>
    </section>

    <section class="product-single-section section--py">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-12 mb-4">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="prouduct-single__thumbnail-image-gallery row flex-column-reverse flex-xl-row">
                                <!-- Product Single Thumbnail View -->
                                <div class="col-12 col-md-12 col-xl-2 mt-2 mt-xl-0">
                                    <div thumbsslider="" class="h-100 swiper product-single-swiper-thumb d-none d-lg-block">
                                        <div class="swiper-wrapper">
                                            <?php foreach($data['product_details']['data']['productFound']['imagesArray'] as $image):?>
                                                <div class="swiper-slide ratio ratio-1x1">
                                                    <img src="<?php echo $image?>" class="w-100 h-100 fit-cover">
                                                </div>
                                            <?php endforeach;?>
                                        </div>
                                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                    </div>
                                </div>
                                <!-- Product Single - Large View -->
                                <div class="col-12 col-md-12 col-xl-10 position-relative">
                                    <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff" class="swiper product-single-swiper-view">
                                        <div class="swiper-wrapper">
                                            <?php foreach($data['product_details']['data']['productFound']['imagesArray'] as $image):?>
                                                <div class="swiper-slide ratio ratio-1x1">
                                                    <img class="img-responsive" src="<?php echo $image?>" class="w-100 h-100 fit-cover">
                                                </div>
                                            <?php endforeach;?>
                                        </div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                        <span class="swiper-notification"></span>
                                    </div>
                                    <a href="javascript:void(0)" class="btn--thumbnails-mp"><img src="<?php echo base_url()?>assets/images/search-icon.png" alt="searc-icon"></a>
                                </div>
                                <!-- Product Gallery Magnific Popup -->
                                <div class="product-single__magnific-container d-none">
                                    <?php foreach($data['product_details']['data']['productFound']['imagesArray'] as $image):?>
                                        <a href="<?php echo $image?>"></a>
                                    <?php endforeach;?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 pt-4 pt-md-0 ps-md-4 ps-xl-4">
                            <h2 class="product-single__title text-dark text-uppercase font-alter"><?php echo $data['product_details']['data']['productFound']['name']?></h2>

                            <div class="d-flex flex-wrap pb-4 border-bottom align-items-center">
                                <div class="product-single__review-container ms-3">
                                    <i class="fa-solid fa-star text-secondary text-xs"></i>
                                    <i class="fa-solid fa-star text-secondary text-xs"></i>
                                    <i class="fa-solid fa-star text-secondary text-xs"></i>
                                    <i class="fa-solid fa-star text-secondary text-xs"></i>
                                    <i class="fa-solid fa-star text-secondary text-xs"></i>
                                    <span class="ms-1 text-xs">10 Review</span>
                                </div>
                                <p class="text-xs mb-0 border-radius-sm ms-sm-3 py-1 px-sm-2"><span class="text-dark bg-secondary px-2 py-1 border-radius-sm ms-1 fw-bold">Available in Stock: <?php echo $data['product_details']['data']['productFound']['stockAvailable']?></span></p>
                                
                            </div>

                            <p class="text-para product-single__short-desc py-4 text-sm"><?php echo $data['product_details']['data']['productFound']['description']?></p>
                            <!-- Product Single Key Highlights -->
                            <div class="mb-4 pt-2">
                                <ul class="key-highlights pb-2">
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__prefix">-</div>
                                        <div class="key-highlight-item__text"><b>Available in Stock: </b><?php echo $data['product_details']['data']['productFound']['stockAvailable']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__prefix">-</div>
                                        <div class="key-highlight-item__text"><b>Quantity in Unit: </b><?php echo $data['product_details']['data']['productFound']['quantityInUnit']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__prefix">-</div>
                                        <div class="key-highlight-item__text"><b>Discounted Price: </b><?php echo $data['product_details']['data']['productFound']['discountedPrice']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__prefix">-</div>
                                        <div class="key-highlight-item__text"><b>Promotional Price: </b><?php echo $data['product_details']['data']['productFound']['promotionalPrice']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__prefix">-</div>
                                        <div class="key-highlight-item__text"><b>Merchant: </b><?php echo $data['product_details']['data']['productFound']['merchant']['name']?></div>
                                    </li>
                                </ul>
                            </div>

                            <div class="row mb-4 align-items-center pt-4 border-top">
                                <div class="col-12 col-lg-11 col-xl-9 col-xxl-8 product-single__price-wrapper">
                                    <!-- Product Sngle Pricing -->
                                    <div class="product-single__price-container d-flex align-items-end">
                                        <h3 class="product-single__sale-price text-primary mb-0 fw-bold font-alter">Rs: <?php echo $data['product_details']['data']['productFound']['price']?></h3>
                                        <?php if($data['product_details']['data']['productFound']['discountedPrice'] > 0):?>
                                            <h5 class=" product-single__regular-price mb-0 fw-bold text-lightText">
                                                Rs: <?php echo ($data['product_details']['data']['productFound']['price']+$data['product_details']['data']['productFound']['discountedPrice'])?>
                                            </h5>
                                        <?php endif;?>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="product-single__review-container d-none">
                                        <span class="product-single__review-stars me-2">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                        </span>
                                        <span class="product-single__review-value me-2 me-lg-0">5.00</span>
                                        <span class="product-single__review-submission d-lg-block">(2 reviews)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Product CTA Buttons wrapper -->
                            <div class="product-single__cta-wrapper mb-4 d-flex flex-wrap flex-xxl-nowrap align-items-center pt-2 pb-4 border-bottom" data-id="<?php echo $data['product_details']['data']['productFound']['_id']?>">
                                <div class="product-single__quantity-button-wrapper d-flex align-items-center me-3">
                                    <div class="form__field d-flex flex-xl-wrap align-items-center mb-3 mb-xl-0">
                                        <div class="product-single__quantity-button quantity-generating-input-container">
                                            <input type="button" value="-" class="qtyminus" field="quantity" />
                                            <input type="text" name="quantity" value="1" class="qty" />
                                            <input type="button" value="+" class="qtyplus" field="quantity" />
                                        </div>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="btn btn-primary d-inline-block product-card__btn--add-to-cart_product_details">Add to Cart</a>
                            </div>

                            <!-- Product Single Meta Info -->
                            <div class="product-single__meta-info pt-2">
                                <div class="row flex--xl-nowrap align-items-center">
                                    <div class="col-12 col-md-12 col-xl-7 site-facility-blocks-wrapper mb-3 mb-xl-0">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="site-facility-block bg-light d-flex">
                                                    <div class="site-facility-block__icon text-dark">
                                                        <i class="fa-solid fa-truck"></i>
                                                    </div>
                                                    <p class="site-facility-block__text text-lightText mb-0 fw--semibold">Free shipping apply to all orders over $100</p>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="site-facility-block bg-light d-flex">
                                                    <div class="site-facility-block__icon text-dark">
                                                        <i class="fa-solid fa-dollar-sign"></i>
                                                    </div>
                                                    <p class="site-facility-block__text text-lightText mb-0 fw--semibold">1 Day returns if you change your mind</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-12 col-xl-5 ps-xl-4">
                                        <ul class="product-single__social-sharing d-flex align-items-center">
                                            <li class="social-sharing__item">
                                                <a href="#" class="social-sharing__item--link fb--link" target="_blank">
                                                    <span class="social-sharing__item-icon"><i class="fa-brands fa-facebook-f"></i></span>
                                                    <span class="social-sharing__item-tooltip tooltip-text">Facebook</span>
                                                </a>
                                            </li>
                                            <li class="social-sharing__item">
                                                <a href="#" class="social-sharing__item--link twitter--link" target="_blank">
                                                    <span class="social-sharing__item-icon"><i class="fa-brands fa-twitter"></i></span>
                                                    <span class="social-sharing__item-tooltip tooltip-text">Twitter</span>
                                                </a>
                                            </li>
                                            <li class="social-sharing__item">
                                                <a href="#" class="social-sharing__item--link whatsapp--link" target="_blank">
                                                    <span class="social-sharing__item-icon"><i class="fa-brands fa-whatsapp"></i></span>
                                                    <span class="social-sharing__item-tooltip tooltip-text">Whatsapp</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 mt-5 product-single-info-tab pt-3">
                    <nav class="product-single__tab d-none d-md-flex bg-light rounded-pill justify-content-center">
                        <div class="nav nav-tabs position-relative" id="nav-tab" role="tablist">
                            <button class="nav-link rounded-pill active" id="nav-description-tab" data-bs-toggle="tab" data-bs-target="#nav-description" type="button" role="tab" aria-controls="nav-description" aria-selected="true">Description</button>
                            <button class="nav-link rounded-pill" id="nav-addi-info-tab" data-bs-toggle="tab" data-bs-target="#nav-addi-info" type="button" role="tab" aria-controls="nav-addi-info" aria-selected="false">Additional information</button>
                            <!-- <button class="nav-link rounded-pill" id="nav-reviews-tab" data-bs-toggle="tab" data-bs-target="#nav-reviews" type="button" role="tab" aria-controls="nav-reviews" aria-selected="false">Reviews(2)</button> -->
                        </div>
                    </nav>
                    <div class="tab-content d-none d-md-block" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-description" role="tabpanel" aria-labelledby="nav-description-tab">
                            <div class="product-single__description">
                                <p class="text--para"><?php echo $data['product_details']['data']['productFound']['description']?></p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-addi-info" role="tabpanel" aria-labelledby="nav-addi-info-tab">
                            <div class="product-single__addi-info mb-5">
                                <ul class="product-single__addi-info-list">
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__text"><b>Available in Stock: </b><?php echo $data['product_details']['data']['productFound']['stockAvailable']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__text"><b>Quantity in Unit: </b><?php echo $data['product_details']['data']['productFound']['quantityInUnit']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__text"><b>Discounted Price: </b><?php echo $data['product_details']['data']['productFound']['discountedPrice']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__text"><b>Promotional Price: </b><?php echo $data['product_details']['data']['productFound']['promotionalPrice']?></div>
                                    </li>
                                    <li class="key-highlight-item">
                                        <div class="key-highlight-item__text"><b>Merchant: </b><?php echo $data['product_details']['data']['productFound']['merchant']['name']?></div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </section>

    <div class="divider-block">
        <div class="container">
            <div class="custom-divider"></div>
        </div>
    </div>
</main>
<?php $this->load->view('template/footer') ?>

<script>
        $(document).ready(function(){
            var addCartBtns = $('.product-card__btn--add-to-cart_product_details');
            addCartBtns.each(function() {
                $(this).on('click', function(e) {
                    e.preventDefault();
                    var qty = $('.product-single__quantity-button input.qty').val();
                    var product_id = $(this).parent().attr('data-id');
                    var url = "cart/update_add_to_cart_ci_home";
                    $.ajax({
                    url: global_config.base_url+url,
                    type: 'POST',
                    data: {
                            product_id: product_id,
                            qty: qty
                            },
                    error: function() {
                        //notificationToastUpdate('error', "The product Can't be added to Cart!");
                    },
                    success: function(data) {
                        $('#cart_count').load(document.URL +  ' #cart_count');
                        alert_flash_message_success('The product Has been added to the Cart successfully!');
                        //location.reload();
                        //notificationToastUpdate('success', "The product Has been added to the Cart successfully!");
                        //console.log(data);
                    }
                    });
                })
            })

            function alert_flash_message_denger(){ 
                $('.alert_flash_message').show();
            }

            function alert_flash_message_success(message){ 
                $('.alert_flash_message').removeClass('d-none');
                $('.alert_flash_message').addClass('d-block');
                $('.alert_flash_message').html('<span class="fw-semibold text-success">'+message+'</span><button type="button" class="border-0 bg-transparent" data-bs-dismiss="alert" aria-label="Close"> <i class="fa fa-close"></i></button>');
                $('.alert_flash_message button').on('click', function(){
                    $('.alert_flash_message').removeClass('d-block');
                    $('.alert_flash_message').addClass('d-none');
                });
            }
        })
    </script>