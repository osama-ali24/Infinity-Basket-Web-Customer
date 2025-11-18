$(document).ready(function () {
  // let oldValue = 0;
  let siteHeader = $('.site-header');
  // let siteHeaderHeight = siteHeader.height();
  // console.log(siteHeaderHeight);
  $(window).scroll(function (e) {
    //navbar shrink
    var siteHeader = $('#siteHeader');
    $(window).scroll(function () {
      if ($(document).scrollTop() > 50) {
        siteHeader.addClass('site-header--shrinked shadow');
      } else {
        siteHeader.removeClass('site-header--shrinked shadow');
      }
    });

    // Scroll Top fade in out
    if ($(document).scrollTop() > 200) {
      $('.scroll-to-top-button').addClass('scroll-to-top-button--show');
    } else {
      $('.scroll-to-top-button').removeClass('scroll-to-top-button--show');
    }

    // if ($(document).scrollTop() > 200) {
    //   // Get the new Value
    //   newValue = window.pageYOffset;

    //   //Subtract the two and conclude
    //   if (oldValue - newValue < 0) {
    //     siteHeader.addClass("site-header--shrinked");
    //   } else if (oldValue - newValue > 0) {
    //     siteHeader.removeClass("site-header--shrinked");
    //   }

    //   // Update the old value
    //   oldValue = newValue;
    // }
  });

  // hero section swiper
  var swiperHero = new Swiper('.hero-swiper', {
    // Optional parameters
    direction: 'horizontal',
    loop: true,
    autoplay: true,
    speed: 3000,
    pauseOnMouseEnter: true,
    // If we need pagination
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      renderCustom: function (swiper, current, total) {
        var names = [];
        $('.swiper-wrapper .swiper-slide').each(function (i) {
          names.push($(this).data('name'));
        });
        var text = '<ul>';
        for (let i = 1; i <= total; i++) {
          if (current == i) {
            text += `<li class="swiper-pagination-bullet active">${names[i]}</li>`;
          } else {
            text += `<li class="swiper-pagination-bullet">${names[i]}</li>`;
          }
        }
        text += '</ul>';
        return text;
      },
    },

    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });

  // Mega menu swiper
  var megaMenuswiperHero = new Swiper('.mega-menu-swiper', {
    // Optional parameters
    direction: 'horizontal',
    loop: true,
    autoplay: true,
    pauseOnMouseEnter: true,
    // If we need pagination
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      renderCustom: function (swiper, current, total) {
        var names = [];
        $('.swiper-wrapper .swiper-slide').each(function (i) {
          names.push($(this).data('name'));
        });
        var text = '<ul>';
        for (let i = 1; i <= total; i++) {
          if (current == i) {
            text += `<li class="swiper-pagination-bullet active">${names[i]}</li>`;
          } else {
            text += `<li class="swiper-pagination-bullet">${names[i]}</li>`;
          }
        }
        text += '</ul>';
        return text;
      },
    },

    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });

  var allCatBtn = $('.btn--all-categories');
  isMegamenuShowing = false;
  // For single megamenu show hide function
  allCatBtn.on('mouseenter', function () {
    $(this).next().addClass('show');
    isMegamenuShowing = true;
  });

  $('html').mouseover(function (event) {
    if (isMegamenuShowing) {
      if ($(event.target).closest('.site-header .mega-menu, .site-header .btn--all-categories').length === 0) {
        $('.site-header .mega-menu').removeClass('show');
        isMegamenuShowing = false;
      }
    }
  });

  // Header Mobile Nav Dropdown Menu
  var navLinks = $('.site-header__mobile-nav > ul li a');
  navLinks.each(function () {
    $(this).next().first().slideUp(0);
  });
  navLinks.each(function () {
    $(this).on('click', function () {
      if ($(this).hasClass('has-dropdown')) {
        $(this).parent().siblings().find('ul').slideUp(300);
        $(this).parent().siblings().find('i').removeClass('fa-minus').addClass('fa-plus');
        $(this).next().first().slideToggle(300);
        if ($(this).find('i').hasClass('fa-plus')) {
          $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
        } else {
          $(this).find('i').removeClass('fa-minus').addClass('fa-plus');
        }
      }
    });
  });

  //Global Search Form select inputs
  $('#plSortByPrice').select2({
    theme: 'bootstrap-5',
    minimumResultsForSearch: -1,
  });
  $('#plSortByRating').select2({
    theme: 'bootstrap-5',
    minimumResultsForSearch: -1,
  });
  $('#orderReviewRating').select2({
    theme: 'bootstrap-5',
    minimumResultsForSearch: -1,
  });

  //Click event to scroll to top
  $('.scroll-to-top-button').click(function () {
    scrollToTop(0, 500);
    return false;
  });

  function scrollToTop(offset, duration) {
    $('html, body').animate({ scrollTop: offset }, duration);
    return false;
  }

  // adding active class to main navigation
  function dynamicCurrentMenuClass(selector) {
    var FileName = window.location.href.split('/').reverse()[0];

    selector.find('li').each(function () {
      var getAnchorHref = $(this).find('a').attr('href');

      if (getAnchorHref == FileName) {
        $(this).find('a').addClass('active');
      }
    });
    // if any li has .current elmnt add class
    selector.children('li').each(function () {
      if ($(this).find('.active').length) {
        $(this).find('a').addClass('active');
      }
    });
    /* if no file name return
    if ("" == FileName) {
      selector.find("li").eq(0).find("a").addClass("active");
    }
    */
  }

  // dynamic active class
  let mainNavUL = $('.site-header .site-header__nav ul');
  let mainMobileNavUL = $('.site-header .site-header__mobile-nav ul');
  dynamicCurrentMenuClass(mainNavUL);
  dynamicCurrentMenuClass(mainMobileNavUL);

  // show password button function
  var showPasswordButtons = $('.form .button--show-password');
  var showPassFlag = false;
  showPasswordButtons.each(function () {
    $(this).on('click', function (e) {
      e.preventDefault();
      if (!showPassFlag) {
        $(this).siblings('input').attr('type', 'text');
        $(this).find('i').removeClass('bi-eye').addClass('bi-eye-slash');
        showPassFlag = true;
      } else {
        $(this).siblings('input').attr('type', 'password');
        $(this).find('i').removeClass('bi-eye-slash').addClass('bi-eye');
        showPassFlag = false;
      }
    });
  });

  //Form material label control
  var formInputs = $('.form__input');
  formInputs.each(function () {
    $(this).on('focus', function () {
      $(this).prev().addClass('anim-label--shrinked');
    });
    $(this).on('blur', function () {
      if ($(this).val().length === 0) $(this).prev().removeClass('anim-label--shrinked');
    });
  });

  // counter homepage
  $('.counter').counterUp({
    delay: 10,
    time: 1000,
  });

  // Add address on cart page
  $('.address-container__button--add-adress').on('click', function () {
    console.log('clicked');
    $('body').addClass('bg-overlay');
  });
  var addAddressOffCanvas = $('#addAddressOffCanvas');
  addAddressOffCanvas.on('hidden.bs.offcanvas', function () {
    $('body').removeClass('bg-overlay');
  });

  // All packages sliders content
  var breakpointsDetails = {
    // when window width is >= 320px
    320: {
      slidesPerView: 2,
      spaceBetween: 8,
    },
    // when window width is >= 480px
    576: {
      slidesPerView: 2,
      spaceBetween: 16,
    },
    767: {
      slidesPerView: 3,
      spaceBetween: 16,
    },
    992: {
      slidesPerView: 4,
      spaceBetween: 16,
    },
    1200: {
      slidesPerView: 5,
      spaceBetween: 16,
    },
  };
  var paginationStructure = {
    el: '.swiper-pagination',
    clickable: true,
    renderCustom: function (swiper, current, total) {
      var names = [];
      $('.swiper-wrapper .swiper-slide').each(function (i) {
        names.push($(this).data('name'));
      });
      var text = '<ul>';
      for (let i = 1; i <= total; i++) {
        if (current == i) {
          text += `<li class="swiper-pagination-bullet active">${names[i]}</li>`;
        } else {
          text += `<li class="swiper-pagination-bullet">${names[i]}</li>`;
        }
      }
      text += '</ul>';
      return text;
    },
  };
  var navigationArrowsHtml = {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  };
  var slider1 = new Swiper('.slider-1', {
    // Optional parameters
    direction: 'horizontal',
    slidesPerView: 5,
    spaceBetween: 10,
    loop: true,
    autoplay: true,
    pauseOnMouseEnter: true,
    breakpoints: breakpointsDetails,
    // If we need pagination
    pagination: paginationStructure,

    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next-1',
      prevEl: '.swiper-button-prev-1',
    },
  });

  // Testimonial Swiper
  var swiperTestimonial = new Swiper('.swiper-testimonial', {
    // Optional parameters
    direction: 'horizontal',
    loop: true,
    autoplay: {
      delay: 5000,
      pauseOnMouseEnter: true,
    },
    breakpoints: {
      768: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      992: {
        slidesPerView: 2,
        spaceBetween: 24,
      },
      1200: {
        slidesPerView: 2,
        spaceBetween: 50,
      },
    },
    // If we need pagination
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      renderCustom: function (swiper, current, total) {
        var names = [];
        $('.swiper-wrapper .swiper-slide').each(function (i) {
          names.push($(this).data('name'));
        });
        var text = '<ul>';
        for (let i = 1; i <= total; i++) {
          if (current == i) {
            text += `<li class="swiper-pagination-bullet active">${names[i]}</li>`;
          } else {
            text += `<li class="swiper-pagination-bullet">${names[i]}</li>`;
          }
        }
        text += '</ul>';
        return text;
      },
    },

    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next--testimonial',
      prevEl: '.swiper-button-prev--testimonial',
    },
  });
  //Trending swiper
  var swiperTrending = new Swiper('.swiper-announement', {
    // Optional parameters
    direction: 'horizontal',
    loop: true,
    autoplay: {
      delay: 5000,
      pauseOnMouseEnter: true,
    },
    breakpoints: {
      768: {
        slidesPerView: 3,
        spaceBetween: 15,
      },
      992: {
        slidesPerView: 3,
        spaceBetween: 15,
      },
      1200: {
        slidesPerView: 4,
        spaceBetween: 15,
      },
    },
    // If we need pagination
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      renderCustom: function (swiper, current, total) {
        var names = [];
        $('.swiper-wrapper .swiper-slide').each(function (i) {
          names.push($(this).data('name'));
        });
        var text = '<ul>';
        for (let i = 1; i <= total; i++) {
          if (current == i) {
            text += `<li class="swiper-pagination-bullet active">${names[i]}</li>`;
          } else {
            text += `<li class="swiper-pagination-bullet">${names[i]}</li>`;
          }
        }
        text += '</ul>';
        return text;
      },
    },

    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next--announcement',
      prevEl: '.swiper-button-prev--announcement',
    },
  });

  // Products Page sub category dropdown menu
  var catItemExpandBtns = $('.category-filter-list .category-filter__item .item__button--expand');

  catItemExpandBtns.each(function () {
    $(this).parent().next().slideUp(0);
    $(this).on('click', function () {
      if (!$(this).hasClass('expanded')) {
        $('.category-filter-list .category-filter__item .item__dropdown-menu').slideUp();
        $('.category-filter-list .category-filter__item .item__button--expand').removeClass('expanded');
        $(this).addClass('expanded');
        $(this).parent().next().slideDown();
      } else {
        $(this).removeClass('expanded');
        $(this).parent().next().slideUp();
      }
    });
  });
  var checkboxes = $('.category-filter__item input.subOption'),
    checkall = $('.category-filter__item .mainOption');

  checkall.each(function () {
    var checkedFlag = false;
    $(this).on('click', function () {
      if (!checkedFlag) {
        $(this).prop('checked', true);
        $(this).parent().parent().find('.subOption').prop('checked', true);
        checkedFlag = true;
      } else {
        $(this).prop('checked', false);
        $(this).parent().parent().find('.subOption').prop('checked', false);
        checkedFlag = false;
      }
    });
  });

  $('#slider-range').slider({
    range: true,
    orientation: 'horizontal',
    min: 0,
    max: 10000,
    values: [0, 10000],
    step: 100,

    slide: function (event, ui) {
      if (ui.values[0] == ui.values[1]) {
        return false;
      }

      $('#min_price').val(ui.values[0]);
      $('#max_price').val(ui.values[1]);
    },
  });

  // Product single page accordion & Faqs page accordion
  $('.set > a').on('click', function () {
    if ($(this).hasClass('active')) {
      $(this).removeClass('active');
      $(this).siblings('.content').slideUp(200);
      $('.set > a i').removeClass('fa-minus').addClass('fa-plus');
    } else {
      $('.set > a i').removeClass('fa-minus').addClass('fa-plus');
      $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
      $('.set > a').removeClass('active');
      $(this).addClass('active');
      $('.content').slideUp(200);
      $(this).siblings('.content').slideDown(200);
    }
  });

  // Filters Toggling on Proudcts Grid Page
  var filterTogglerBtn = $('.products-grid-section .products-grid__btn--filter-toggler');
  var filterWrapperEl = $('.products-grid-section .filters-wrapper');
  isFiltersActive = false;
  filterTogglerBtn.on('click', function () {
    if (!isFiltersActive) {
      filterWrapperEl.slideDown(300);
      isFiltersActive = true;
      $('html, body').animate({ scrollTop: 200 }, 500);
      return false;
    } else {
      filterWrapperEl.slideUp(300);
      isFiltersActive = false;
    }
  });

  // Product single page swiper gallery
  var swiper = new Swiper('.product-single-swiper-thumb', {
    direction: 'vertical',
    spaceBetween: 10,
    slidesPerView: 4,
    freeMode: true,
    watchSlidesProgress: true,
  });
  var swiper2 = new Swiper('.product-single-swiper-view', {
    spaceBetween: 0,
    speed: 1000,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    thumbs: {
      swiper: swiper,
    },
  });

  // quanity increment and decrement funciton
  var qtyPlusBtns = $('.qtyplus');
  var qtyMinusBtns = $('.qtyminus');

  qtyPlusBtns.each(function () {
    $(this).on('click', function () {
      var getVal = $(this).prev().val();
      getVal = parseInt(getVal);
      // console.log(typeof getVal);
      $(this)
        .prev()
        .attr('value', getVal + 1);
    });
  });

  qtyMinusBtns.each(function () {
    $(this).on('click', function () {
      console.log('clicked');
      var getVal = $(this).next().val();
      getVal = parseInt(getVal);
      if (getVal > 1) {
        $(this)
          .next()
          .attr('value', getVal - 1);
      }
    });
  });

  // search form function in header
  var searchTriggerBtn = $('.site-header .site-header__button--search');
  var searchFormContainerEl = $('.site-header .search-form-container');
  var searchFormContainerBtnClose = $('.site-header .search-form-container .search-form-container__btn--close');
  var isSearchFormOpened = false;
  searchTriggerBtn.on('click', function () {
    if (!isSearchFormOpened) {
      console.log('clicked');
      searchFormContainerEl.addClass('search-form-container--shown');
      isSearchFormOpened = true;
    }
  });

  searchFormContainerBtnClose.on('click', function () {
    searchFormContainerEl.removeClass('search-form-container--shown');
    isSearchFormOpened = false;
  });

  // Custom Dropdown menu
  var dropdownMenuBtnEl = $('.custom-dropdown-btn');
  var isAnyDropdownMenuActive = false;
  dropdownMenuBtnEl.each(function () {
    $(this).on('click', function () {
      var getTarget = $(this).attr('data-target');
      if (!isAnyDropdownMenuActive) {
        $('#' + getTarget + '').addClass('custom-dropdown-menu--show');
        isAnyDropdownMenuActive = true;
      } else {
        $('#' + getTarget + '').removeClass('custom-dropdown-menu--show');
        isAnyDropdownMenuActive = false;
      }
    });
  });

  $('html').click(function (event) {
    if ($(event.target).closest('.custom-dropdown-menu, .custom-dropdown-btn').length === 0) {
      if (isAnyDropdownMenuActive) {
        $('.custom-dropdown-menu').removeClass('custom-dropdown-menu--show');
      }
    }
  });

  // Color variation buttons function on product single page
  var productSingleColorVarBtns = $('.product-single__color-wrapper a');
  productSingleColorVarBtns.each(function () {
    $(this).on('click', function () {
      // getting the color attribute name
      var getColorAttName = $(this).attr('data-color');
      // console.log(getColorAttName);
      $('.product-single__color-wrapper a').removeClass('active');
      $(this).addClass('active');
    });
  });

  // Products Grid Category Filter list
  var categoryLinks = $('.products-grid-section .filter-item .category-list li');
  categoryLinks.each(function () {
    $(this).on('click', function () {
      $('.products-grid-section .filter-item .category-list li').removeClass('active');
      $(this).addClass('active');
      var getDataID = $(this).attr('data-id');
      // console.log(getDataID);
      // Do filtering using data id
    });
  });

  $('.btn--thumbnails-mp').on('click', function () {
    $('.product-single__magnific-container')
      .magnificPopup({
        delegate: 'a',
        type: 'image',
        gallery: {
          enabled: true,
        },
      })
      .magnificPopup('open');
  });

  // Copy text from referral form
  var refCopyBtn = $('.referral-form__btn--copy-text');

  refCopyBtn.on('click', function () {
    var copyText = $('.referral-form__input');

    copyText.select();
    // copyText.setSelectionRange(0, 99999);

    navigator.clipboard.writeText(copyText.val());

    $('#copyTextModal').modal('show');
  });

  // Login page
  var btnRegister = $('.btn--to-register');
  var btnLogin = $('.btn--to-login');
  var formsWrapper = $('.user-action-section .forms-wrapper');
  var isSlideLeft = false;
  btnRegister.on('click', function () {
    formsWrapper.addClass('forms-wrapper--slide-left');
    isSlideLeft = true;
    scrollToTop(330, 500);
  });

  btnLogin.on('click', function () {
    if (isSlideLeft) {
      formsWrapper.removeClass('forms-wrapper--slide-left');
      isSlideLeft = false;
      scrollToTop(330, 500);
    }
  });

  // Forget Password Modal Triggering
  $('.btn--forgot-password').on('click', function (e) {
    e.preventDefault();
    $('#forgetPasswordModal').modal('show');
  });

  // Login Form validation
  $('#loginForm').validate();

  // Register Form Validation
  $('#registerForm').validate();

  // Forget Password Form
  $('#forgetPasswordForm').validate();

  // Add address form validation
  $('#addAddressForm').validate();

  // Add address form
  var addAddressBtn = $('.address-container__btn--add-adress');
  var addAddressForm = $('.add-address-form');
  var cancelAddAddressBtn = $('.add-address-form__btn--cancel-address');
  var isAddAddressFormOpened = false;
  addAddressBtn.on('click', function () {
    addAddressForm.slideDown(300);
    isAddAddressFormOpened = true;
  });

  cancelAddAddressBtn.on('click', function () {
    if (isAddAddressFormOpened) {
      // addAddressForm.reset();
      addAddressForm.slideUp(300);
      isAddAddressFormOpened = false;
    }
  });

  // $("#slider-range").slider({
  //   range: true,
  //   orientation: "horizontal",
  //   min: 0,
  //   max: 10000,
  //   values: [0, 10000],
  //   step: 100,

  //   slide: function (event, ui) {
  //     if (ui.values[0] == ui.values[1]) {
  //       return false;
  //     }

  //     $("#min_price").val(ui.values[0]);
  //     $("#max_price").val(ui.values[1]);
  //   },
  // });

  // Profile form save and edit function
  var profileFormEditBtn = $('.profile-form__btn--edit');
  var profileFormSaveBtn = $('.profile-form__btn--save');
  var profileForm = $('.profile-form');
  var isProfileFormEditable = false;
  profileFormEditBtn.on('click', function (e) {
    e.preventDefault();
    profileForm.addClass('profile-form--editable');
    isProfileFormEditable = true;
  });

  profileFormSaveBtn.on('click', function (e) {
    if (isProfileFormEditable) {
      e.preventDefault();
      // Do something after profile form update
      profileForm.removeClass('profile-form--editable');
      isProfileFormEditable = true;
    }
  });

  // My account address table edit btns
  var editAddressBtns = $('.address-table__btn--row-edit');
  editAddressBtns.each(function () {
    $(this).on('click', function (e) {
      e.preventDefault();
      $('#myAccountEditAddress').modal('show');
    });
  });

  // My account address table edit btns
  var removeAddressBtns = $('.address-table__btn--row-remove');
  removeAddressBtns.each(function () {
    $(this).on('click', function (e) {
      e.preventDefault();
      $('#myAccountRemoveAddress').modal('show');
    });
  });

  // Payment Form
  var creditly = Creditly.initialize('.payment-card-form .expiration-month-and-year', '.creditly-wrapper .credit-card-number', '.creditly-wrapper .security-code', '.creditly-wrapper .card-type');
  $('.creditly-card-form .submit').click(function (e) {
    e.preventDefault();

    if (output) {
      // Your validated credit card output
      console.log(output);
    }
  });

  // Payment Card selection
  var paymentCardItems = $('.saved-card-container .card-list__item');
  paymentCardItems.on('click', function () {
    $('.saved-card-container .card-list__item').removeClass('active');

    $(this).addClass('active');
    // console.log($(this).attr("data-id"));
  });

  // Custom Checkboxes
  var customCheckboxes = $('.custom-checkbox');
  customCheckboxes.each(function () {
    $(this).on('click', function (e) {
      e.preventDefault();
      $('.custom-checkbox').attr('selected', false);
      $(this).attr('selected', true);

      var getID = $(this).attr('id');
      // console.log(getID);
      if (getID === 'checkoutToCOD') {
        console.log('do something');
      } else if (getID === 'checkoutToPayment') {
        console.log('do something about payment');
      }
    });
  });

  // Select Store Block
  var storeBlocks = $('.select-store-offcanvas .store-block');
  storeBlocks.each(function () {
    $(this).on('click', function (e) {
      e.preventDefault();
      //console.log($(this).attr('data-id'));
      $('.select-store-offcanvas .store-block').removeClass('selected');
      $(this).addClass('selected');

      // Do some ajax request
    });
  });

  // Add Review Btn
  var addAReviewBtn = $('.btn--add-a-review');
  addAReviewBtn.on('click', function(e) {
    e.preventDefault();
    $('#reviewFormContainer').removeClass('d-none');
  })
});
