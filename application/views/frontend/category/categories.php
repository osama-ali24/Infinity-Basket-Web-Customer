<?php $this->load->view('template/header') ?>
<main class="site-content site-content--products">
    <section class="pagetitle-section">
        <h2 class="text-primary py-2 text-uppercase text-center fw-bold position-relative font-alter">Products</h2>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center position-relative">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fw-semibold"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item fw-semibold active" aria-current="page"><span class="text-dark bg-secondary px-2 py-1 border-radius-sm ms-1">Products</span></li>
            </ol>
        </nav>
    </section>
    <!-- Products Grid -->
    <div class="products-grid-section section--py">
        <div class="container">
            <div class="row flex-column-reverse flex-xl-row">
                <div class="col-2 col-xl-2 col-xxl-2 "></div>
                <div class="col-8 col-xl-8 col-xxl-8 pt-3 pt-xl-0">
                    <div class="products-grid__top border-bottom">
                        <div class="row align-items-center justify-content-end justify-content-md-between">
                            <div class="col-12 col-md-12">
                                <div class="selected-store d-flex align-items-center mb-3 mb-lg-0">
                                    <?php
                                        $get_popular_product_from_api = $this->api_read_lib->product_get_api()['data']['merchantDetails'];
                                        // echo "<pre>";
                                        // print_r($get_popular_product_from_api);
                                    ?>
                                    <a href="#" class="selected-store__thumbnail ratio ratio-1x1 rounded-circle overflow-auto">
                                        <img src="<?php echo $get_popular_product_from_api['image']?>" alt="Store Title" class="w-100 h-100 fit-cover">
                                    </a>
                                    <div class="selected-store__details ps-2">
                                        <a href="#" class="dark-link fw-bold text-sm mb-1 ps-1 d-inline-block">
                                            <?php echo $get_popular_product_from_api['name']?>
                                        </a>
                                        <p class="text-lightText text-xs mb-0 ps-1">
                                            <?php echo $get_popular_product_from_api['address']?>
                                        </p>
                                        <p class="text-lightText text-xs mb-0 ps-1">
                                            <?php echo $get_popular_product_from_api['phoneNumber']?>
                                        </p>
                                        <p class="mb-0 fw-bold ms-1"><a href="#" class="primary-link text-xs text-decoration-underline" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSelectStore" aria-controls="offcanvasSelectStore">Change Store</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="products-grid__main">
                        <div class="products-grid mb-3">
                            <?php foreach($data['get_product_by_category']['data']['productsFound'] as $get_product_by_category):?>
                            <div class="product-card shadow border-radius-lg">
                                <div class="product-card__header">
                                    <a href="<?php echo base_url('product/'.$get_product_by_category['_id'])?>" class="d-block ratio ratio-1x1 product-card__thumbnail">
                                        <img src="<?php echo $get_product_by_category['image']?>" alt="Product Title 1" class="w-100 h-100">
                                    </a>
                                </div>
                                <div class="product-card__body" data_alias="" data-id="<?php echo $get_product_by_category['_id']?>">
                                    <a href="<?php echo base_url('product/'.$get_product_by_category['_id'])?>" class="d-block product-card__title mb-2"><?php echo substr($get_product_by_category['name'],0,15)?>...</a>
                                    <div class="d-flex justify-content-between">
                                        <div class="product-card__price-container d-flex align-items-end">
                                            <p class="sale-price ms-2 fw-bold mb-0">RS: <?php echo $get_product_by_category['price']?></p>
                                            <?php if($get_product_by_category['discountedPrice'] > 0):?>
                                                <p class="regular-price text-dark text-decoration-line-through fw-bold mb-0">RS: <?php echo ucwords($get_product_by_category['price'] + $get_product_by_category['discountedPrice']);?></p>
                                            <?php endif;?>
                                        </div>
                                    </div>
                                    <div class="product-card__cta-container d-flex justify-content-between">
                                        <a href="#" class="d-inline-block btn btn-secondary product-card__btn--add-to-cart">Add
                                            To Cart</a>
                                        <div class="d-flex">
                                            <a href="<?php echo base_url('product/'.$get_product_by_category['_id'])?>" class="product-card__btn product-card__btn--go-to-details">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach;?>
                        </div>
                        <!-- Pagination -->
                        <!-- <div class="d-flex justify-content-center pt-4">
                            <nav aria-label="Page navigation example" class="d-inline-block">
                                <ul class="pagination">
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div> -->
                    </div>
                </div>
                <div class="col-2 col-xl-2 col-xxl-2 "></div>
            </div>
        </div>
        <a href=" javascript:void(0)" class="btn btn-secondary shadow px-3 py-2 d-inline-block text-sm products-grid__btn--filter-toggler d-xl-none"><i class="fa-solid fa-filter me-1"></i>Filter</a>
    </div>
</main>
<?php $this->load->view('template/footer') ?>