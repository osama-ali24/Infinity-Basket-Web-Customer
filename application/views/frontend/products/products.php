<?php $this->load->view('template/header');?>
<style>
    .products-grid__filter{
        position: sticky;
        top: 187px;
        overflow-y: scroll;
        height: 800px;
    }
</style>
<main class="site-content site-content--products">
    <section class="pagetitle-section">
        <h2 class="text-primary py-2 text-uppercase text-center fw-bold position-relative font-alter">Products</h2>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center position-relative">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fw-semibold"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item fw-semibold active" aria-current="page"><span
                        class="text-dark bg-secondary px-2 py-1 border-radius-sm ms-1">Products</span></li>
            </ol>
        </nav>
    </section>
    <!-- Products Grid -->
    <?php  $api_result_decode = $this->api_read_lib->product_get_api();?>
    <div class="products-grid-section section--py">
        <div class="container">
            <div class="row flex-column-reverse flex-xl-row">
                <div class="col-12 col-xl-8 col-xxl-9 pt-3 pt-xl-0">
                    <div class="products-grid__top border-bottom">
                        <div class="row align-items-center justify-content-end justify-content-md-between">
                            <div class="col-12 col-md-6">
                                <div class="selected-store d-flex align-items-center mb-3 mb-lg-0">
                                    <a href="#"
                                        class="selected-store__thumbnail ratio ratio-1x1 rounded-circle overflow-auto">
                                        <img src="<?php echo $api_result_decode['data']['merchantDetails']['image'];?>" alt="Store Title"
                                            class="w-100 h-100 fit-cover">
                                    </a>
                                    <div class="selected-store__details ps-2">
                                        <a href="#" class="dark-link fw-bold text-sm mb-1 ps-1 d-inline-block"><?php echo $api_result_decode['data']['merchantDetails']['name'];?></a>
                                        <p class="text-lightText text-xs mb-0 ps-1"><?php echo $api_result_decode['data']['merchantDetails']['address']?></p>
                                        <p class="mb-0 fw-bold ms-1"><a href="#"class="primary-link text-xs text-decoration-underline"data-bs-toggle="offcanvas" data-bs-target="#offcanvasSelectStore"aria-controls="offcanvasSelectStore">Change Store</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="products-grid__main" id="product_fetch">
                        <div class="products-grid mb-3">
                            <?php foreach($data['products'] as $products):?>
                                <div class="product-card shadow border-radius-lg">
                                    <div class="product-card__header">
                                        <a href="<?php echo base_url('product/').$products['_id']?>"class="d-block ratio ratio-1x1 product-card__thumbnail">
                                            <img src="<?php echo $products['image']?>" alt="<?php echo $products['name']?>"
                                                class="w-100 h-100">
                                        </a>
                                    </div>
                                    <div class="product-card__body" data_alias="" data-id="<?php echo $products['_id']?>">
                                        <a href="<?php echo base_url('product/').$products['_id']?>" class="d-block product-card__title mb-2"><?php echo substr($products['name'],0,15)?>...</a>
                                        <div class="d-flex justify-content-between">
                                            <div class="product-card__price-container d-flex align-items-end">
                                                <?php if($products['discountedPrice'] > 0):?>
                                                    <p class="regular-price text-dark text-decoration-line-through fw-bold mb-0">RS: <?php echo $products['price'] + $products['discountedPrice']?></p>
                                                <?php endif;?>
                                                <p class="sale-price ms-2 fw-bold mb-0">RS: <?php echo $products['price']?></p>
                                            </div>
                                        </div>
                                        <div class="product-card__cta-container d-flex justify-content-between">
                                            <a href="#" class="d-inline-block btn btn-secondary product-card__btn--add-to-cart">Add
                                                To Cart</a>
                                            <div class="d-flex">
                                                <a href="<?php echo base_url('product/').$products['_id']?>" class="product-card__btn product-card__btn--go-to-details">
                                                    <i class="fa-regular fa-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach;?>
                        </div>
                        <div class="d-flex justify-content-center pt-4">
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
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-4 col-xxl-3 mb-4 mb-xl-0 filters-wrapper">
                    <div class="products-grid__filter">
                        <div class="filter-item filter-item--price-range border border-radius-lg">
                            <h4 class="text-dark fw-bold filter-item__heading">Filter By Price</h4>
                            <div class="range-slider">
                                <span class="rangeValues"></span>
                                <div class="d-flex justify-content-between align-items-center pb-2">
                                    <span class="rangeValues--min text-dark fw-semibold h6" data-val="">$100</span>
                                    <span class="rangeValues--max text-dark fw-semibold h6" data-val="">$500</span>
                                </div>
                                <input value="1000" min="1000" max="50000" step="500" type="range">
                                <input value="50000" min="1000" max="50000" step="500" type="range">
                            </div>
                            <div class="text-lg-end pt-4">
                                <a href="javascript:void(0)"
                                    class="btn btn-secondary px-3 py-2 rounded-pill d-inline-block">Apply</a>
                            </div>
                        </div>
                        <div class="filter-item border border-radius-lg">
                            <h4 class="text-dark fw-bold filter-item__heading">Categories</h4>
                            <?php foreach($data['get_all_category'] as $get_all_category):?>
                                <div class="set category_name">
                                    <a href="javascript:void(0)" data-id ="<?php echo $get_all_category['_id']?>" ><?php echo $get_all_category['name']?></a>
                                </div>
                            <?php endforeach;?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href=" javascript:void(0)"
            class="btn btn-secondary shadow px-3 py-2 d-inline-block text-sm products-grid__btn--filter-toggler d-xl-none"><i class="fa-solid fa-filter me-1"></i>Filter</a>
    </div>
</main>
<?php $this->load->view('template/footer');?>
<script>
    $(document).ready(function(){
        var categoryName = $('.category_name');
        categoryName.each(function() {
            $(this).on('click',function(e){
                e.preventDefault();
                var categoryId = $(this).children().attr('data-id');
                console.log(categoryId);
                var url = "home/product_listing";
                $.ajax({
                    url: global_config.base_url+url,
                    type: 'POST',
                    data: {
                            categoryId: categoryId,
                            },
                    error: function() {
                        //notificationToastUpdate('error', "The product Can't be added to Cart!");
                    },
                    success: function(data) {
                        $('#product_fetch').load(document.URL +  ' #product_fetch');
                        //alert_flash_message_success('The product Has been added to the Cart successfully!');
                        //location.reload();
                        //notificationToastUpdate('success', "The product Has been added to the Cart successfully!");
                        console.log(data);
                    }
                });
            });
        })
    })
</script>
