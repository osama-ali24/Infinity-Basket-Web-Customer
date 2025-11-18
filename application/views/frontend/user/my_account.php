<?php $this->load->view('template/header')?>
<main class="site-content site-content--my-account overflow-x-hidden">
    <section class="bg-primaryDark account-overview-section py-5">
        <div class="container">
            <div class="row account-overview align-items-center flex-column-reverse flex-md-row">
                <div class="col-12 col-md-6 text-center text-md-start">
                    <h4 class="text-white"><?php echo $data['user_profile']['firstName']." ".$data['user_profile']['lastName']?></h4>
                    <p class="text-white"><span class="pe-2"><?php echo $data['user_profile']['email']?></span>|<span class="ps-2"><?php echo $data['user_profile']['phoneNumber']?></span></p>
                </div>
                <div class="col-12 col-md-6 d-flex justify-content-center justify-content-md-end">
                    <figure class="account-overview__profile-img d-flex align-items-center justify-content-center rounded-circle overflow-hidden">
                        <img src="<?php if(!empty($data['user_profile']['profileImage'])){echo $data['user_profile']['profileImage'];}else{echo base_url('assets/images/user.png');}?>" alt="profile title" class="w-100 h-100 fit-cover">
                        <div class="upload-btn-wrapper">
                            <button class="btn text-white text-xs">Upload a file</button>
                            <input type="file" name="myfile" />
                        </div>
                    </figure>
                </div>
            </div>
        </div>
    </section>
    <section class="account-main-section section--pb">
        <div class="container">
            <ul class="nav nav-pills mb-3 account-main__tab" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa-solid fa-user me-2"></i>Profile</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-address-tab" data-bs-toggle="pill" data-bs-target="#pills-address" type="button" role="tab" aria-controls="pills-address" aria-selected="false"><i class="fa-solid fa-address-book me-2"></i>Address Book</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-orders-tab" data-bs-toggle="pill" data-bs-target="#pills-orders" type="button" role="tab" aria-controls="pills-orders" aria-selected="false"><i class="fa-solid fa-list me-2"></i>Orders</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-payments-tab" data-bs-toggle="pill" data-bs-target="#pills-payments" type="button" role="tab" aria-controls="pills-payments" aria-selected="false"><i class="fa-solid fa-credit-card me-2"></i>Payments</button>
                </li>
            </ul>
            <div class="tab-content pt-5" id="pills-tabContent">
                <!-- Profile Tab Content -->
                <div class="tab-pane fade active" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="row">
                        <div class="col-12 col-lg-10 col-xl-8">
                            <div class="profile-form-container p-4 bg-light border border-radius-lg">
                                <h5 class="text-dark mb-4">My Profile</h5>
                                <form action="#" class="form profile-form" id="profileForm">
                                    <div class="row">
                                        <div class="form__field col-md-6">
                                            <label for="email" class="text-sm fw-semibold text-dark mb-2">First Name<span class="text-danger">*</span></label>
                                            <input type="text" name="pf_firstname" value="<?php echo $data['user_profile']['firstName'];?>" class="form__input" placeholder="Firstname" required />
                                        </div>
                                        <div class="form__field col-md-6">
                                            <label for="email" class="text-sm fw-semibold text-dark mb-2">Last Name<span class="text-danger">*</span></label>
                                            <input type="text" name="pf_lastname" value="<?php echo $data['user_profile']['lastName'];?>" class="form__input" placeholder="Lastname" required />
                                        </div>
                                        <div class="form__field col-md-6">
                                            <label for="email" class="text-sm fw-semibold text-dark mb-2">Email Address<span class="text-danger">*</span></label>
                                            <input type="text" name="pf_email" value="<?php echo $data['user_profile']['email'];?>" class="form__input" placeholder="Email Address" required />
                                        </div>
                                        <div class="form__field col-md-6">
                                            <label for="email" class="text-sm fw-semibold text-dark mb-2">Phone Number<span class="text-danger">*</span></label>
                                            <input type="text" name="pf_phone" value="<?php echo $data['user_profile']['phoneNumber'];?>" class="form__input" placeholder="Phone Number" required />
                                        </div>
                                        <div class="form__field col-md-6">
                                            <label for="email" class="text-sm fw-semibold text-dark mb-2">Password<span class="text-danger">*</span></label>
                                            <input type="password" name="pf_password" value="" class="form__input" placeholder="Password" required />
                                            <a href="javascript:void(0)" class="button--show-password p-1"><i class="bi bi-eye"></i></a>
                                        </div>
                                    </div>
                                    <div class="profile-form__btns-container d-flex justify-content-end">
                                        <button role="button" class="btn btn-secondary d-inline-block profile-form__btn--edit"><i class="bi bi-pencil-square me-2"></i>Edit</button>
                                        <button type="submit" class="btn btn-primary d-inline-block profile-form__btn--save ms-3">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Address Tab Content -->
                <div class="tab-pane fade" id="pills-address" role="tabpanel" aria-labelledby="pills-address-tab">
                    <h5 class="text-dark mb-4">Address Books</h5>
                    <div class="table-responsive">
                        <table class="table address-table mb-4">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Street Address</th>
                                    <th scope="col">City</th>
                                    <th scope="col">Country</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $user_address =  json_decode($data['user_address'], true)['data']['addresses'];?>
                                <?php foreach($user_address as $address):?>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td><?php echo $address['description'];?></td>
                                        <td><?php echo $address['city'];?></td>
                                        <td><?php echo $address['country'];?></td>
                                        <td class="d-flex align-items-center justify-content-end">
                                            <a href="#" class="address-table__btn--row-edit d-inline-block me-3 btn btn-outline-light text-dark">Edit</a>
                                            <?php if($address['isSelected'] >0):?>
                                            <a href="#" class="address-table__btn--row-set-default d-inline-block btn btn-secondary me-3">Default</a>
                                            <?php else:?>
                                                <a href="#" class="address-table__btn--row-set-default d-inline-block btn btn-primary me-3">Make Default</a>
                                            <?php endif;?>
                                            <a href="#" class="address-table__btn--row-remove d-inline-block p-1 text-danger">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pt-2 text-end">
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addAddress" class="account-main__btn--add-address btn btn-primary d-inline-block">Add New Address</a>
                    </div>
                </div>
                <!-- Orders Tab Content -->
                <div class="tab-pane fade" id="pills-orders" role="tabpanel" aria-labelledby="pills-orders-tab">
                    <nav class="mb-4">
                        <div class="nav nav-tabs orders-tab border-0" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="nav-active-orders-tab" data-bs-toggle="tab" data-bs-target="#nav-active-orders" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Active Orders</button>
                            <button class="nav-link" id="nav-past-orders-tab" data-bs-toggle="tab" data-bs-target="#nav-past-orders" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Past Orders</button>
                        </div>
                    </nav>
                    <div class="tab-content pt-2" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-active-orders" role="tabpanel" aria-labelledby="nav-active-orders-tab">
                            <div class="table-responsive">
                                <table class="table order-table mb-4">
                                    <thead>
                                        <tr>
                                            <th scope="col">Merchant Name</th>
                                            <th scope="col">Order ID</th>
                                            <th scope="col">Total Products</th>
                                            <th scope="col">Total Price</th>
                                            <th scope="col">Order Time</th>
                                            <th scope="col">Order Status</th>
                                            <th scope="col">Order Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Infinity F8</td>
                                            <td>1034</td>
                                            <td>2</td>
                                            <td>520.00</td>
                                            <td>10:10am<br>2022/08/02</td>
                                            <td>
                                                <p class="text-info fw-bold text-uppercase text-sm">Pending</p>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-secondary">More Details</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Infinity F8</td>
                                            <td>1033</td>
                                            <td>2</td>
                                            <td>740.00</td>
                                            <td>07:10pm<br>2022/07/02</td>
                                            <td>
                                                <p class="text-danger fw-bold text-uppercase text-sm">Cancelled By User</p>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-secondary">More Details</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Infinity F8</td>
                                            <td>1020</td>
                                            <td>2</td>
                                            <td>300.00</td>
                                            <td>07:10pm<br>2022/06/02</td>
                                            <td>
                                                <p class="text-danger fw-bold text-uppercase text-sm">Timed Out</p>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-secondary">More Details</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-past-orders" role="tabpanel" aria-labelledby="nav-past-orders-tab">
                            <div class="table-responsive">
                                <table class="table order-table mb-4">
                                    <thead>
                                        <tr>
                                            <th scope="col">Merchant Name</th>
                                            <th scope="col">Order ID</th>
                                            <th scope="col">Total Products</th>
                                            <th scope="col">Total Price</th>
                                            <th scope="col">Order Time</th>
                                            <th scope="col">Order Status</th>
                                            <th scope="col">Order Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Infinity F8</td>
                                            <td>1034</td>
                                            <td>2</td>
                                            <td>520.00</td>
                                            <td>10:10am<br>2022/08/02</td>
                                            <td>
                                                <p class="text-info fw-bold text-uppercase text-sm">Pending</p>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-secondary">More Details</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Infinity F8</td>
                                            <td>1033</td>
                                            <td>2</td>
                                            <td>740.00</td>
                                            <td>07:10pm<br>2022/07/02</td>
                                            <td>
                                                <p class="text-danger fw-bold text-uppercase text-sm">Cancelled By User</p>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-secondary">More Details</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Infinity F8</td>
                                            <td>1020</td>
                                            <td>2</td>
                                            <td>300.00</td>
                                            <td>07:10pm<br>2022/06/02</td>
                                            <td>
                                                <p class="text-danger fw-bold text-uppercase text-sm">Timed Out</p>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-secondary">More Details</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Infinity F8</td>
                                            <td>1020</td>
                                            <td>2</td>
                                            <td>300.00</td>
                                            <td>07:10pm<br>2022/06/02</td>
                                            <td>
                                                <p class="text-danger fw-bold text-uppercase text-sm">Timed Out</p>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-secondary">More Details</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Payment Tab Content -->
                <div class="tab-pane fade" id="pills-payments" role="tabpanel" aria-labelledby="pills-payments-tab">
                    <div class="row justify-content-between">
                        <div class="col-12 col-md-6 col-lg-5 mb-4 mb-md-0">
                            <h4 class="text-dark fw-semibold mb-4">Add New</h4>
                            <form action="#" class="form payment-card-form creditly-card-form" id="addPaymentCardDetails">
                                <div class="creditly-wrapper bg-transparent">
                                    <div class="form__field">
                                        <label for="Card Number" class="mb-2 text-dark text-sm fw-semibold">Card Number<span class="text-danger">*</span></label>
                                        <input type="text" value="" name="pcf_card_number" class="form__input credit-card-number" autocomplete="cc-number" autocompletetype="cc-number" x-autocompletetype="cc-number" required>
                                    </div>
                                    <div class="form__field">
                                        <label for="Card Holder Number" class="mb-2 text-dark text-sm fw-semibold">Card Holder Number<span class="text-danger">*</span></label>
                                        <input type="text" name="pcf_card_holder" class="form__input" required>
                                    </div>
                                    <div class="form__field row">
                                        <div class="col-6 ps-0">
                                            <label for="Card Holder Number" class="mb-2 text-dark text-sm fw-semibold">Valid Through<span class="text-danger">*</span></label>
                                            <input type="text" name="pcf_valid_through" class="form__input expiration-month-and-year" required>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <label for="Card CVC" class="mb-2 text-dark text-sm fw-semibold">CVC<span class="text-danger">*</span></label>
                                            <input type="text" name="pcf_cvc" class="form__input security-code" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary d-block w-100">Add</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 col-md-6 col-lg-5 pt-3 pt-md-0">
                            <div class="saved-card-container">
                                <ul class="card-list">
                                    <li class="card-list__item active" data-id="1">
                                        <div class="card-item shadow border-radius-lg">
                                            <div class="row align-items-center position-relative">
                                                <div class="col-5">
                                                    <h6 class="text-white text-uppercase">Visa</h6>
                                                </div>
                                                <div class="col-7 text-end">
                                                    <h6 class="card-item__number text-white mb-1">
                                                        **** **** **** <span>1234</span>
                                                    </h6>
                                                    <p class="text-white text-xs mb-0">Expirty 07/34</p>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="card-list__item" data-id="2">
                                        <div class="card-item shadow border-radius-lg">
                                            <div class="row align-items-center position-relative">
                                                <div class="col-5">
                                                    <h6 class="text-white text-uppercase">Visa</h6>
                                                </div>
                                                <div class="col-7 text-end">
                                                    <h6 class="card-item__number text-white mb-1">
                                                        **** **** **** <span>1234</span>
                                                    </h6>
                                                    <p class="text-white text-xs mb-0">Expirty 07/34</p>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="card-list__item" data-id="3">
                                        <div class="card-item shadow border-radius-lg">
                                            <div class="row align-items-center position-relative">
                                                <div class="col-5">
                                                    <h6 class="text-white text-uppercase">Visa</h6>
                                                </div>
                                                <div class="col-7 text-end">
                                                    <h6 class="card-item__number text-white mb-1">
                                                        **** **** **** <span>1234</span>
                                                    </h6>
                                                    <p class="text-white text-xs mb-0">Expirty 07/34</p>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Edit Address Modal -->
    <div class=" modal fade modal--edit-address" id="myAccountEditAddress" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-md-4">
                    <form action="#" class="edit-address-form form" id="editAddressForm">
                        <div class="row">
                            <div class="form__field col-12">
                                <label class="fw-semibold mb-2 text-sm ms-3">Address<span class="text-danger">*</span></label>
                                <input type="text" value="1/20 Lorem Ipsum Street, Lorem City, Lorem 5050" class="form__input" name="ea_address" required>
                            </div>
                            <div class="form__field col-12">
                                <label class="fw-semibold mb-2 text-sm ms-3">Door / Flat No.<span class="text-danger">*</span></label>
                                <input type="text" value="1/20 Lorem Ipsum Street" class="form__input" name="ea_door" required>
                            </div>
                            <div class="form__field col-6">
                                <label class="fw-semibold mb-2 text-sm ms-3">City<span class="text-danger">*</span></label>
                                <input type="text" value="New York" class="form__input" name="ea_city" required>
                            </div>
                            <div class="form__field col-6">
                                <label class="fw-semibold mb-2 text-sm ms-3">Pin Code<span class="text-danger">*</span></label>
                                <input type="text" value="505050" class="form__input" name="ea_pin" required>
                            </div>
                            <div class="form__field col-12">
                                <label class="fw-semibold mb-2 text-sm ms-3">State<span class="text-danger">*</span></label>
                                <input type="text" value="New York" class="form__input" name="ea_state" required>
                            </div>
                            <div class="col-12 mt-2 d-flex justify-content-end align-items-center">
                                <a href="javascript:void(0)" class="add-address-form__btn--cancel-address fw-medium text-danger d-inline-block me-3 text-uppercase" data-bs-dismiss="modal">Cancel</a>
                                <button type="submit" class="d-inline-block btn btn-primary">Save address</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Address Modal -->
    <div class="modal fade modal--add-address" id="addAddress" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-3 p-md-4">
                    <form action="#" class="add-address-form form p-3 p-lg-4" id="addAddressForm">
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
                                <a href="javascript:void(0)" class="fw-medium text-danger d-inline-block me-3" data-bs-dismiss="modal">Cancel</a>
                                <button type="submit" class="d-inline-block btn btn-primary">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Address Modal -->
    <div class="modal fade modal--remove-address" id="myAccountRemoveAddress" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center pt-4">
                    <h1 class="text-danger mb-3"><i class="bi bi-info-circle-fill"></i></h1>
                    <h5 class="text-dark">Do you want to delete this address?</h5>
                </div>
                <div class="modal-footer d-flex justify-content-center pb-4">
                    <button type="button" class="btn text-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-secondary">Yes, Delete Please</button>
                </div>
            </div>
        </div>
    </div>
</main>
<?php $this->load->view('template/footer') ?>