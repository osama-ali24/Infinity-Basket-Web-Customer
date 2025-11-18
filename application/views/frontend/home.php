<?php $this->load->view('/template/header');?>

<main class="site-content site-content--home">
    <!-- Hero section -->
    <section class="hero-section">
        <div class="swiper hero-swiper">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper">
                <!-- Slides -->
                <div class="swiper-slide">
                    <div class="slide-content-wrapper text-center text-lg-start">
                        <div class="container">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-12 col-lg-6">
                                    <p class="text-dark text-uppercase mb-3 mb-md-4 mb-lg-5">Exclusive Offer <span class="bg-primary text-white rounded-pill py-1 px-3 ms-2">20% Off</span></p>
                                    <h1 class="fw-bold text-primary text-uppercase mb-3 font-alter">Specialist In The <span class="text-secondary fw-bold">Grocery</span> Stores</h1>
                                    <h4 class="text-dark fw-semibold pt-1">Only this week. Don’t miss...</h4>
                                    <p class="mb-4 mb-lg-5">from <span class="text-primary fw-bold h4">79.99</span></p>
                                    <div>
                                        <a href="<?php echo base_url('products')?>" class="btn btn-outline-primary position-relative slide__btn--to-shop text-nowrap"><span class="text">Start Shopping</span><span class="me-2 icon"><i class="fa-solid fa-arrow-right-long"></i></span></a>
                                    </div>

                                </div>
                                <div class="col-9 col-md-6 col-lg-6">
                                    <img src="<?php echo base_url()?>/assets/images/hero-6-1-3.webp" alt="product image" class="d-inline-block">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="slide-content-wrapper text-center text-lg-start">
                        <div class="container">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-12 col-lg-6">
                                    <p class="text-dark text-uppercase mb-3 mb-md-4 mb-lg-5">Exclusive Offer <span class="bg-primary text-white rounded-pill py-1 px-3 ms-2">20% Off</span></p>
                                    <h1 class="fw-bold text-primary text-uppercase mb-3 font-alter">Specialist In The <span class="text-secondary fw-bold">Grocery</span> Stores</h1>
                                    <h4 class="text-dark fw-semibold pt-1">Only this week. Don’t miss...</h4>
                                    <p class="mb-4 mb-lg-5">from <span class="text-primary fw-bold h4">97.99</span></p>
                                    <div>
                                        <a href="<?php echo base_url('products')?>" class="btn btn-outline-primary position-relative slide__btn--to-shop text-nowrap"><span class="text">Start Shopping</span><span class="me-2 icon"><i class="fa-solid fa-arrow-right-long"></i></span></a>
                                    </div>

                                </div>
                                <div class="col-9 col-md-6 col-lg-6">
                                    <img src="<?php echo base_url()?>/assets/images/hero-6-1-3.webp" alt="product image" class="d-inline-block">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>

        </div>
    </section>

    <!-- promo card section -->
    <section class="promo-card-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-6 col-xl-4 card-block-container mb-4">
                    <div class="card-block border border-radius-lg px-3 py-5 position-relative">
                        <div class="row px-1 py-4">
                            <div class="col-8 col-md-7 text-md-center card-block__body">
                                <p class="fw-bold text-uppercase mb-2 font-alter">Originally Produce</p>
                                <h3 class="text-primary fw-bold text-uppercase mb-4">Energy Drinks</h3>
                                <div class="pt-2">
                                    <a href="<?php echo base_url('category/627c0ab604888152e395087a')?>" class="d-inline-block btn btn-primary">Shop Now</a>
                                </div>
                            </div>
                            <div class="card-block__img-container">
                                <img src="<?php echo base_url()?>/assets/images/img-promo-1.webp" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 col-xl-4 card-block-container mb-4 pt-2 pt-md-0">
                    <div class="card-block border border-radius-lg px-3 py-5 position-relative">
                        <div class="row px-1 py-4">
                            <div class="col-8 col-md-7 text-md-center card-block__body">
                                <p class="fw-bold text-uppercase mb-2 font-alter">Originally Produce</p>
                                <h3 class="text-secondary fw-bold text-uppercase mb-4">Hair Oil</h3>
                                <div class="pt-2">
                                    <a href="<?php echo base_url('category/627c046c04888152e3950300')?>" class="d-inline-block btn btn-secondary">Shop Now</a>
                                </div>
                            </div>
                            <div class="card-block__img-container">
                                <img src="<?php echo base_url()?>/assets/images/img-promo-2.webp" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 col-xl-4 card-block-container pt-2 pt-lg-0">
                    <div class="card-block border border-radius-lg px-3 py-5 position-relative">
                        <div class="row px-1 py-4">
                            <div class="col-8 col-md-7 text-md-center card-block__body">
                                <p class="fw-bold text-uppercase mb-2 font-alter">Originally Produce</p>
                                <h3 class="text-primary fw-bold text-uppercase mb-4">Energy Drinks</h3>
                                <div class="pt-2">
                                    <a href="<?php echo base_url('category/627c0ab604888152e395087a')?>" class="d-inline-block btn btn-primary">Shop Now</a>
                                </div>
                            </div>
                            <div class="card-block__img-container">
                                <img src="<?php echo base_url()?>/assets/images/img-promo-3.webp" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Sellers Section -->
    <section class="section--pb products-section best-sellers-section">
        <div class="container">
            <div class="row align-items-center mb-4 mb-lg-5">
                <div class="col-12 col-md-6">
                    <h2 class="text-dark text-uppercase fw-normal text-center text-md-start">Best Sellers</h2>
                </div>
            </div>

            <div class="products-grid pt-2 pt-md-3 pt-lg-0 mb-4 mb-md-0">
                <?php
                    $get_popular_product_from_api = $this->api_read_lib->product_get_api()['data']['popularProducts'];
                    shuffle($get_popular_product_from_api);
                    $popular_product = array_slice($get_popular_product_from_api, 0,8);
                ?>
                <?php foreach($popular_product as $popular_products):?>
                <div class="product-card shadow border-radius-lg">
                    <div class="product-card__header">
                        <a href="<?php echo base_url('product/'.$popular_products['_id'])?>" class="d-block ratio ratio-1x1 product-card__thumbnail">
                            <img src="<?php echo $popular_products['image']?>" alt="Product Title 1" class="w-100 h-100">
                        </a>
                    </div>
                    <div class="product-card__body" data_alias="<?php echo $popular_products['alias']?>" data-id="<?php echo $popular_products['_id']?>">
                        <a href="<?php echo base_url('product/'.$popular_products['_id'])?>" class="d-block product-card__title mb-2 h6"><?php echo substr($popular_products['name'],0,15)?>...</a>
                        <div class="d-flex justify-content-between">
                            <div class="product-card__price-container d-flex align-items-end">
                                <?php if($popular_products['discountedPrice'] > 0):?>
                                    <p class="regular-price text-dark text-decoration-line-through fw-bold mb-0">RS: <?php echo ucwords($popular_products['price'] + $popular_products['discountedPrice']);?></p>
                                <?php endif;?>
                                <p class="sale-price ms-2 fw-bold mb-0">RS: <?php echo $popular_products['price']?></p>
                            </div>
                        </div>

                        <div class="product-card__cta-container d-flex justify-content-between">
                            <a href="#" class="d-inline-block btn btn-secondary product-card__btn--add-to-cart">Add To Cart</a>
                            <div class="d-flex">
                                <a href="<?php echo base_url('product/'.$popular_products['_id'])?>" class="product-card__btn product-card__btn--go-to-details">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach;?>
            </div>
            <div class="d-md-none pt-3 text-center">
                <a href="<?php echo base_url('products')?>" class="d-inline-block btn btn-outline-light text-dark">View All</a>
            </div>
        </div>
    </section>

    <!-- Promo Code Section -->
    <section class="promo-apply-section">
        <div class="container">
            <div class="promo-inner-wrapper bg-primary rounded">
                <div class="row">
                    <div class="col-12 col-md-7 col-lg-6">
                        <h2 class="text-white fw-light text-uppercase mb-4 text-center text-sm-start">Promocode</h2>
                        <h5 class="text-white mb-4 pt-3 text-center text-sm-start">Its a grocery app, that delivers in a <span class="fw-semibold">10 KM radius</span>.</h5>

                        <form action="#" class="form promo-apply-form">
                            <div class="form__field d-flex bg-white p-1 border-radius">
                                <input type="text" class="form__input bg-transparent form__input--no-focus border-0" name="pa_input" placeholder="Enter your promo code here.." required>
                                <button type="submit" class="btn btn-primary">Apply</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- New Products  -->
    <section class="section--py products-section new-products-section">
        <div class="container">
            <div class="row align-items-center mb-4 mb-lg-5">
                <div class="col-12 col-md-6">
                    <h2 class="text-dark text-uppercase fw-normal text-center text-md-start">Latest Arrival</h2>
                </div>
                <div class="col-12 col-md-6 d-none d-md-inline-block text-end">
                    <a href="#"  class="d-inline-block btn btn-outline-light text-dark">View All</a>
                </div>
            </div>

            <div class="products-grid pt-2 pt-md-3 pt-lg-0 mb-4 mb-md-0">
                <?php 
                    $get_popular_products = $this->api_read_lib->get_popular_products_by_outlet('33.68', '73.04');
                    // echo "<pre>";
                    // print_r($get_popular_products['data']['popularProducts']);
                ?>
                <?php foreach($get_popular_products['data']['popularProducts'] as $popular_product_result):?>
                    <div class="product-card shadow border-radius-lg">
                    <div class="product-card__header">
                        <a href="<?php echo base_url('product/'.$popular_product_result['_id'])?>" class="d-block ratio ratio-1x1 product-card__thumbnail">
                            <img src="<?php echo $popular_product_result['image']?>" alt="Product Title 1" class="w-100 h-100">
                        </a>
                    </div>
                    <div class="product-card__body" data_alias="" data-id="<?php echo $popular_product_result['_id']?>">
                        <a href="<?php echo base_url('product/'.$popular_product_result['_id'])?>" class="d-block product-card__title mb-2 h6"><?php echo substr($popular_product_result['name'],0,15)?>...</a>
                        <div class="d-flex justify-content-between">
                            <div class="product-card__price-container d-flex align-items-end">
                                <?php if($popular_product_result['discountedPrice'] > 0):?>
                                    <p class="regular-price text-dark text-decoration-line-through fw-bold mb-0">RS: <?php echo $popular_product_result['price'] + $popular_product_result['discountedPrice']?></p>
                                <?php endif;?>
                                <p class="sale-price ms-2 fw-bold mb-0">RS: <?php echo $popular_product_result['price']?></p>
                            </div>
                        </div>

                        <div class="product-card__cta-container d-flex justify-content-between">
                            <a href="#" class="d-inline-block btn btn-secondary product-card__btn--add-to-cart">Add To Cart</a>
                            <div class="d-flex">
                                <a href="<?php echo base_url('product/'.$popular_product_result['_id'])?>" class="product-card__btn product-card__btn--go-to-details">
                                    <i class="fa-regular fa-eye" ></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach;?>
            </div>

            <div class="d-md-none pt-3 text-center">
                <a href="#" class="d-inline-block btn btn-outline-light text-dark">View All</a>
            </div>
        </div>
    </section>

    <!-- Adv section -->
    <section class="sale-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <a href="#" class="d-block">
                        <img src="<?php echo base_url()?>/assets/images/banner-1.webp" alt="" class="w-100">
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4 mb-4 pt-2 pt-md-0">
                    <a href="#" class="d-block">
                        <img src="<?php echo base_url()?>/assets/images/banner-2.webp" alt="" class="w-100">
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4 pt-2 pt-lg-0">
                    <a href="#" class="d-block">
                        <img src="<?php echo base_url()?>/assets/images/banner-3.webp" alt="" class="w-100">
                    </a>
                </div>
            </div>
    </section>

    <!-- Weekend Offer -->
    <section class="weekend-offer-section section--py">
        <div class="container">
            <div class="offer-wrapper text-center rounded shadow">
                <h5 class="text-dark fw-normal text-uppercase">Weekend Offer</h5>
                <h2 class="text-primary fw-bold text-uppercase mb-4">Organic Foods Up To 50% off</h2>
                <a href="#" class="btn btn-primary d-inline-block">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- Download App Section -->
    <section class="download-app-section bg-primary">
        <div class="container pt-5">
            <div class="row inner-wrapper section--py">
                <div class="col-12 col-md-8 col-lg-6">
                    <h3 class="text-white text-center text-md-start text-uppercase mb-4">Download App To Order</h3>
                    <div class="row mb-4 justify-content-center justify-content-md-start">
                        <div class="col-6 col-md-4">
                            <a href="#" class="d-block">
                                <img src="<?php echo base_url()?>/assets/images/app-store-gplay.webp" alt="Google Play">
                            </a>
                        </div>
                        <div class="col-6 col-md-4">
                            <a href="#" class="d-block">
                                <img src="<?php echo base_url()?>/assets/images/app-store-apple.webp" alt="Apple Store">
                            </a>
                        </div>
                    </div>
                    <form action="#" class="form subscribe-form pt-4">
                        <div class="form__field d-flex bg-white jqm-search-results-highlight p-1 border-radius">
                            <input type="text" class="form__input bg-transparent form__input--no-focus border-0" name="nl_input" placeholder="Enter your email here..." required>
                            <button type="submit" class="btn btn-primary border-radius">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php $this->load->view('/template/footer');?>