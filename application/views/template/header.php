<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url() ?>/assets/images/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url() ?>/assets/images/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url() ?>/assets/images/favicon-16x16.png" />
    <link rel="stylesheet" href="<?php echo base_url() ?>/assets/vendors/youtube-video-popup/youtube-overlay.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.2/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="<?php echo base_url() ?>/assets/vendors/magnific-popup/dist/magnific-popup.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>/assets/vendors/creditly-js/creditly.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>/assets/css/style.min.css" />
    <title>Infinity Basket</title>
</head>
<?php $api_result_decode = $this->api_read_lib->product_get_api(); ?>
<!-- Site Header -->
<header class="site-header" id="siteHeader">
    <div class="site-header__top bg-light">
        <div class="container">
            <div class="d-flex justify-content-end justify-content-lg-between">
                <div class="contact-info-wrapper d-none d-lg-flex align-items-center w-auto">
                    <a href="tel:0518469501" class="dark-link fw-medium pe-3 border-dark border-end">(051) 8469501</a>
                    <a href="mailto:contact@myinifinitybasket.com" class="dark-link fw-medium ps-3">contact@myinifinitybasket.com</a>
                </div>
                <a href="#" class="text-dark bg-secondary py-2 px-3 d-inline-block fw-medium btn--select-store" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSelectStore" aria-controls="offcanvasSelectStore"><i class="fa-solid fa-location-crosshairs"></i><span class="ms-2">Choose Location</span></a>
            </div>
        </div>
        <!-- Select Store offcanvas -->
        <div class="offcanvas offcanvas-top select-store-offcanvas" tabindex="-1" id="offcanvasSelectStore" aria-labelledby="offcanvasTopSelectStoreLabel">
            <div class="offcanvas-header d-flex align-items-center">
                <h5 id="offcanvasTopLabel" class="text-uppercase text-dark mb-0 text-center d-block w-100">Select Store</h5>
                <button type="button" class="bg-transparent border-0 text-danger fs-4" data-bs-dismiss="offcanvas" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="offcanvas-body">
                <div class="store-block-wrapper">
                    <a href="#" class="store-block text-center" data-id="<?php echo $api_result_decode['data']['merchantDetails']['_id']; ?>">
                        <div class="store-block__header mb-2 ratio ratio-1x1 rounded-circle overflow-hidden">
                            <img src="<?php echo $api_result_decode['data']['merchantDetails']['image'];?>" class="w-100 h-100 fit-cover" alt="Store Title">
                        </div>
                        <div class="store-block__body">
                            <p class="text-dark text-xs mb-2 fw-bold store-block__title"><?php echo $api_result_decode['data']['merchantDetails']['name'] ?></p>
                            <p class="text-xs text-para store-block__address mb-0"><?php echo $api_result_decode['data']['merchantDetails']['address'] ?>
                            </p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="site-header__middle bg-white">
        <div class="container">
            <div class="site-header__inner-wrapper d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <a href="<?php echo base_url() ?>" class="d-inline-block site-header__logo me-4">
                        <img src="<?php echo base_url() ?>/assets/images/logo-dark.png" alt="logo" />
                    </a>
                </div>
                <?php echo form_open('search', array('class' => 'form search-form search-form--lg d-none d-lg-inline-block')) ?>
                    <div class="form__field mb-0 bg-light d-flex justify-content-between">
                        <input type="text" name="product_name" placeholder="Search product here..." class="bg-light rounded-pill" required>
                        <button type="submit" class="search-form__btn--search"><i class="bi bi-search"></i></button>
                    </div>
                <?php echo form_close() ?>
                <ul class="d-flex align-items-center site-header__cta-wrapper">
                    <li> <a href="javascript:void(0)" class="site-header__button--search d-lg-none"><img src="<?php echo base_url() ?>/assets/images/search-icon.png" width="25" alt="Search Icon"></a></li>
                    <li class="mt-n1">
                        <a class="dropdown-toggle bg-transparent" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?php echo base_url() ?>/assets/images/my-account-icon.png" width="20" class="d-inline-block" alt="My Account">
                        </a>
                        <ul class="dropdown-menu p-0 m-0 border-0 shadow border-radius-sm overflow-hidden">
                            <?php if(!empty($this->session->userdata('user_id'))):?>
                                <li><a class="dropdown-item" href="<?php echo base_url('my-account') ?>"><i class="bi bi-person me-2"></i>My
                                        Account</a></li>
                                <li><a class="dropdown-item" href="<?php echo base_url('logout')?>"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
                            <?php else:?>
                                <li><a class="dropdown-item" href="<?php echo base_url('login') ?>"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
                            <?php endif;?>
                        </ul>
                    </li>
                    <li id="cart_count">
                        <a href="<?php echo base_url('cart') ?>" class="site-header__button--cart"><img src="<?php echo base_url() ?>/assets/images/cart-icon.png" alt="Cart Icon"><span class="value"><?php echo $this->cart->total_items(); ?></span></a>
                    </li>
                    <li>
                        <a class="site-header__button--nav-toggler d-lg-none" data-bs-toggle="offcanvas" href="#offcanvasMobileNav" role="button" aria-controls="offcanvasMobileNav"><i class="bi bi-list"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="site-header__bottom bg-primary d-none d-lg-block">
        <div class="container position-relative">
            <div class="d-flex">
                <a href="javascript:void(0)" class="btn btn-secondary rounded-0 btn--all-categories">
                    <i class="fa-solid fa-bars"></i>
                    <span class="ms-2 d-none d-xl-inline-block">All Cateogories</span>
                </a>
                <div class="mega-menu bg-white shadow p-3">
                    <div class="grid-wrapper overflow-auto">
                        <?php for ($i = 1; $i < 5; $i++) : ?>
                            <?php
                            $start_from = $i * 15;
                            $category = array_slice($api_result_decode['data']['categories'], $start_from, 15);
                            ?>
                            <div class="grid-item">
                                <ul class="sub-items-list">
                                    <?php foreach ($category as $categories) : ?>
                                        <li>
                                            <a href="<?php echo base_url('category/' . $categories['_id']) ?>"><?php echo $categories['name'] ?></a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endfor; ?>
                        <div class="grid-item d-none d-xl-inline-block">
                            <div class="swiper mega-menu-swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <a href="#" class="d-block w-100 h-100">
                                            <img src="<?php echo base_url() ?>/assets/images/mega-cat-1.webp" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Main Navigation Menu -->
                <nav class="site-header__nav w-auto d-none d-lg-inline-block">
                    <ul class="d-flex justify-content-between align-items-center">
                        <li>
                            <a href="<?php echo base_url('products') ?>">Air Freshners</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('products') ?>">Mope And Brushes</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('products') ?>">Battery Cell</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('products') ?>">Uncategories</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('products') ?>">Candies</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <!-- Mobile Nav -->
    <div class="offcanvas offcanvas-end bg-primary" tabindex="-1" id="offcanvasMobileNav" aria-labelledby="offcanvasMobileNav">
        <div class="offcanvas-header">
            <div>&nbsp;</div>
            <button type="button" class="btn-close text-reset bg-transparent border-0 p-2 text-white h5" data-bs-dismiss="offcanvas" aria-label="Close"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="offcanvas-body">
            <div class="dropdown mt-3">
                <nav class="site-header__mobile-nav">
                    <ul class="mobile-nav">
                        <li>
                            <a href="#">Air Freshners</a>
                        </li>
                        <li>
                            <a href="#">Mope And Brushes</a>
                        </li>
                        <li>
                            <a href="#">Battery Cell</a>
                        </li>
                        <li>
                            <a href="#">Uncategories</a>
                        </li>
                        <li>
                            <a href="#">Candies</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <!-- Search Form -->
    <div class="search-form-container bg-light">
        <a href="javascript:void(0)" class="search-form-container__btn--close text-danger h5"><i class="bi bi-x-lg"></i></a>
        <?php echo form_open('search', array('class' => 'form search-form')) ?>
        <div class="form__field">
            <input type="text" name="ps_inp" placeholder="Search product here..." required>
            <button type="submit" class="search-form__btn--search"><i class="bi bi-search"></i></button>
        </div>
        <?php echo form_close() ?>
    </div>
</header>
<div class="site-header__extra position-sticky" style="top:180px;z-index:1050;">
    <div class="container">
        <div class="border border-success p-3 mb-4 d-flex align-items-center justify-content-between rounded-1 alert_flash_message d-none mt-5 bg-white" role="alert">
            <button type="button" class="border-0 bg-transparent" data-bs-dismiss="alert" aria-label="Close"> <i class="fa fa-close"></i></button>
        </div>
    </div>
</div>
<script>
    <?php
    $config = array(
        'base_url' => base_url()
    );
    echo 'var global_config=' . json_encode($config) . ';';
    ?>
</script>