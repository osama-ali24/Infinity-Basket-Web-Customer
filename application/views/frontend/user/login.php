<?php $this->load->view('template/header')?>
<main class="site-content site-content--login">
    <section class="pagetitle-section">
        <h2 class="text-primary py-2 text-uppercase text-center fw-bold position-relative font-alter">Login</h2>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center position-relative">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fw-semibold"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item fw-semibold active" aria-current="page"><span class="text-dark bg-secondary px-2 py-1 border-radius-sm ms-1">Login</span></li>
            </ol>
        </nav>
    </section>
    <section class="user-action-section user-action-section--login section--py position-relative bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-9 col-lg-11 col-xl-6 col-xxl-5 overflow-hidden">
                    <div class="forms-wrapper d-flex">
                        <div class="form-container form-container--login mx-1 mx-md-0 overflow-hidden">
                            <div class="px-3 py-4 p-md-4 p-lg-5 bg-white shadow border-radius-lg">
                                <h3 class="text-dark fw-bold mb-2 pt-3 pt-lg-0 text-center">Login</h3>
                                <p class="text-lightText mb-4 text-center">Welcome back! Login to your account.</p>
                                <?php echo form_open(base_url('user/login_data_check'), array('class' => 'form login-form pt-2','id' => 'loginForm','autocomplete'=> 'new-passord' ))?>
                                    <div class="form__field">
                                        <label for="email" class="text-sm fw-semibold text-dark mb-2 ms-3">Email Address<span class="text-danger">*</span></label>
                                        <input type="text" name="email" class="form__input" placeholder="Email Address" required autocomplete="new-password"/>
                                    </div>
                                    <div class="form__field mb-4">
                                        <label for="email" class="text-sm fw-semibold text-dark mb-2 ms-3">Password<span class="text-danger">*</span></label>
                                        <input type="password" name="password" class="form__input" placeholder="Password" required autocomplete="new-password" />
                                        <a href="javascript:void(0)" class="button--show-password p-1"><i class="bi bi-eye"></i></a>
                                    </div>
                                    <button type="submit" class="btn btn-primary d-block w-100">Login</button>
                                <?php echo form_close()?>
                                <p class="text--para mt-3 mb-0 text-center pb-3 pb-lg-0">Don't have an account? <a href="javascript:void(0)" class="btn--to-register fw-semibold text-decoration-underline text--highlight">Register Now</a> or <br>Forgot you password? <a href="javascript:void(0)" class="btn--forgot-password fw-semibold text-decoration-underline">Click Here</a></p>
                            </div>
                        </div>
                        <div class="form-container form-container--register mx-1 mx-md-0 overflow-hidden">
                            <div class="px-3 py-4 p-md-4 p-lg-5 bg-white border-radius-lg shadow">
                                <h3 class="text-dark fw-bold mb-2 pt-3 pt-lg-0 text-center">Register</h3>
                                <p class="text-lightText mb-4 text-center">Fill in your details below to create an infinity account.</p>
                                <form action="#" class="form register-form" id="registerForm">
                                    <div class="form__field">
                                        <label for="email" class="text-sm fw-semibold text-dark mb-2 ms-3">First Name<span class="text-danger">*</span></label>
                                        <input type="text" name="r_firstname" class="form__input" placeholder="Firstname" required />
                                    </div>
                                    <div class="form__field">
                                        <label for="email" class="text-sm fw-semibold text-dark mb-2 ms-3">Last Name<span class="text-danger">*</span></label>
                                        <input type="text" name="r_lastname" class="form__input" placeholder="Lastname" required />
                                    </div>
                                    <div class="form__field">
                                        <label for="email" class="text-sm fw-semibold text-dark mb-2 ms-3">Email Address<span class="text-danger">*</span></label>
                                        <input type="text" name="r_email" class="form__input" placeholder="Email Address" required />
                                    </div>
                                    <div class="form__field">
                                        <label for="email" class="text-sm fw-semibold text-dark mb-2 ms-3">Phone Number<span class="text-danger">*</span></label>
                                        <input type="text" name="r_phone" class="form__input" placeholder="Phone Number" required />
                                    </div>
                                    <div class="form__field">
                                        <label for="email" class="text-sm fw-semibold text-dark mb-2 ms-3">Password<span class="text-danger">*</span></label>
                                        <input type="password" name="r_password" class="form__input" placeholder="Password" required />
                                        <a href="javascript:void(0)" class="button--show-password p-1"><i class="bi bi-eye"></i></a>
                                    </div>
                                    <p class="mb-4 text-lightText text-xs text-center">
                                        By signing up you agree to our <a href="#" class="primary-link text-xs text-decoration-underline fw-semibold">Terms's & Condition</a> and <a href="#" class="primary-link text-xs text-decoration-underline fw-semibold">Privacy Service</a>
                                    </p>
                                    <button type="submit" class="btn btn-primary d-block w-100">Register</button>
                                </form>
                                <p class="text-center text--para mb-0 mt-4 pb-3 pb-lg-0">Already have an account? <a href="javascipt:void(0)" class="btn--to-login text-decoration-underline text--highlight fw-semibold">Click here</a> to Login</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Forget Password Modal -->
    <!-- Modal -->
    <div class="modal fade" id="forgetPasswordModal" tabindex="-1" aria-labelledby="forgetPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body pt-5">
                    <div class="row justify-content-center mb-3">
                        <div class="col-12 col-md-12 col-lg-10 text-center">
                            <h6 class="text-dark">Enter your mobile number<br>associated with your account to log in</h6>
                        </div>
                    </div>
                    <form action="#" class="form forget-password-form" id="forgetPasswordForm">
                        <div class="form__field">
                            <input type="number" name="fp_inp" class="form__input" min="10" max="11" placeholder="Enter your phone number..." required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-secondary d-inline-block">Send Code</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center pt-3">
                    <a href="javascript:void(0)" class="dark-link d-inline-block fw-semibold" data-bs-dismiss="modal">Back to login</a>
                </div>
            </div>
        </div>
    </div>
</main>
<?php $this->load->view('template/footer')?>