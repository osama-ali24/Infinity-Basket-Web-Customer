<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.min.css">
    <title>Document</title>
</head>

<style>
body {
    width: 100vw;
    height: 100vh;
}

.left-col,
.right-col {
    height: 100%;
}

.left-col {
    clip-path: polygon(0 0, 90% 0, 100% 100%, 0% 100%);
    background-image: linear-gradient(to right, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.8)), url(https://images.unsplash.com/photo-1617575520398-551b0b0ac355?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1074&q=80);
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
}

.left-col img {
    padding: 2rem;
    border: 2px solid var(--bs-secondary);
    border-radius: 5px;
}
</style>

<body>
    <div class="page h-100 w-100">
        <div class="row g-0 h-100">
            <div class="col-12 col-lg-6 left-col d-flex align-items-center justify-content-center bg-light"><img src="assets/images/viva-logo.png" alt=""></div>
            <div class="col-12 col-lg-6 right-col d-flex align-items-center justify-content-center">
                <div>
                    <h1 class="font-serif mb-4 text-primary">Coming Soon</h1>
                    <form action="#" class="form newsletter-form pt-2">
                        <div class="form__field border border-1 rounded-pill bg-white d-flex justify-content-around"><input type="text" name="n_input" class="form__input bg-transparent rounded-pill border-0 form__input--no-focus" placeholder="Enter your email here..." required><button type="submit" class="btn btn-secondary">Send</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>