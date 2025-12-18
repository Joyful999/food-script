  <!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>FoodScript</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" href="/asset/img/my logo4.png">
    <!-- Normalize Css -->
    <link rel="stylesheet" href="/asset/css/normalize.css">
    <!-- Main Css -->
    <link rel="stylesheet" href="/asset/css/main.css">
    <!-- Bootstrap Css -->
    <link rel="stylesheet" href="/asset/css/bootstrap.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="/asset/css/animate.min.css">
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="/asset/css/fontawesome-all.min.css">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="/asset/fonts/flaticon.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="/asset/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/asset/css/owl.theme.default.min.css">
    <!-- Custom Css -->
    <link rel="stylesheet" href="/asset/style.css">
    <!-- Modernizr Js -->
    <script src="/asset/js/modernizr-3.6.0.min.js"></script>
</head>

<body>

    <!-- Preloader End Here -->
    <!-- ScrollUp Start Here -->
    <a href="#wrapper" data-type="section-switch" class="scrollup">
        <i class="fas fa-angle-double-up"></i>
    </a>
    <!-- ScrollUp End Here -->
    <div id="wrapper" class="wrapper">
        <!-- Header Area Start Here -->
        <header class="header-one">
            <div id="header-main-menu" class="header-main-menu header-sticky">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-md-3 col-sm-4 col-4 possition-static">
                            <div class="site-logo-mobile">
                                <a href="index.html" class="sticky-logo-light"><img src="/asset/img/logo-light.png" alt="Site Logo"></a>
                                <a href="index.html" class="sticky-logo-dark"><img src="/asset/img/logo-dark.png" alt="Site Logo"></a>
                            </div>
                            <nav class="site-nav">
                                <ul id="site-menu" class="site-menu">
                                    <li><a href="{{route('welcome')}}">Home</a></li>
                                    <li>
                                        <a href="{{route('category')}}">Category</a>
                                    </li>
                                    <li>
                                        <a href="#">Recipes</a>
                                        <ul class="dropdown-menu-col-1">
                                            <li>
                                                <a href="{{route('user.pro-feature')}}">Recipe Generator & Meal Planner (Pro Feature)</a>
                                            </li>

                                        </ul>
                                    </li>

                                    <li><a href="{{route('contact')}}">Contact</a></li>

                                </ul>
                            </nav>
                        </div>
                        <div class="col-lg-4 col-md-9 col-sm-8 col-8 d-flex align-items-center justify-content-end">
                            <div class="nav-action-elements-layout1">
                                <ul>
                                    <li>
                                        <div class="cart-wrap cart-on-mobile d-lg-none">
                                            <div class="cart-info">
                                                <i class="flaticon-shopping-bag"></i>
                                                <div class="cart-amount"><span class="item-currency">$</span>00</div>
                                            </div>
                                            <div class="cart-items">
                                                <div class="cart-item">
                                                    <div class="cart-img">
                                                        <a href="#">
                                                            <img src="/asset/img/product/top-product1.jpg" alt="product" class="img-fluid">
                                                        </a>
                                                    </div>
                                                    <div class="cart-title">
                                                        <a href="#">Pressure</a>
                                                        <span>Code: STPT601</span>
                                                    </div>
                                                    <div class="cart-quantity">X 1</div>
                                                    <div class="cart-price">$249</div>
                                                    <div class="cart-trash">
                                                        <a href="#">
                                                            <i class="far fa-trash-alt"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="cart-item">
                                                    <div class="cart-img">
                                                        <a href="#">
                                                            <img src="/asset/img/product/top-product2.jpg" alt="product" class="img-fluid">
                                                        </a>
                                                    </div>
                                                    <div class="cart-title">
                                                        <a href="#">Stethoscope</a>
                                                        <span>Code: STPT602</span>
                                                    </div>
                                                    <div class="cart-quantity">X 1</div>
                                                    <div class="cart-price">$189</div>
                                                    <div class="cart-trash">
                                                        <a href="#">
                                                            <i class="far fa-trash-alt"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="cart-item">
                                                    <div class="cart-img">
                                                        <a href="#">
                                                            <img src="/asset/img/product/top-product3.jpg" alt="product" class="img-fluid">
                                                        </a>
                                                    </div>
                                                    <div class="cart-title">
                                                        <a href="#">Microscope</a>
                                                        <span>Code: STPT603</span>
                                                    </div>
                                                    <div class="cart-quantity">X 2</div>
                                                    <div class="cart-price">$379</div>
                                                    <div class="cart-trash">
                                                        <a href="#">
                                                            <i class="far fa-trash-alt"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="cart-item">
                                                    <div class="cart-btn">
                                                        <a href="#" class="item-btn">View Cart</a>
                                                        <a href="#" class="item-btn">Checkout</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="{{route('login')}}">
                                        <button type="button" class="login-btn" data-toggle="modal" data-target="#myModal">
                                            <i class="flaticon-profile"></i>Login
                                        </button>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{route('register')}}" class="fill-btn"><i class="flaticon-plus-1"></i>Register</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="mob-menu-open toggle-menu">
                                <span class="bar"></span>
                                <span class="bar"></span>
                                <span class="bar"></span>
                                <span class="bar"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-bottom d-none d-lg-block">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-12 d-none d-lg-block">
                            <div class="site-logo-desktop">
                                <a href="#" class="main-logo"><img src="/asset/img/my_logo.png" alt="Site Logo" style="height: 90px; width: 200px;"></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </header>

        {{$slot}}

         <footer class="ranna-bg-dark">
            <div class="container">
                <div class="footer-logo">
                    <a href="#"><img src="/asset/img/my_logo.png" alt="Site Logo" style="height: 90px; width: 200px;"></a>
                </div>

            </div>
        </footer>
        <!-- Footer Area End Here -->
    </div>




    <!-- Jquery Js -->
    <script src="/asset/js/jquery-3.3.1.min.js"></script>
    <!-- Bootstrap Js -->
    <script src="/asset/js/popper.min.js"></script>
    <!-- Bootstrap Js -->
    <script src="/asset/js/bootstrap.min.js"></script>
    <!-- Plugins Js -->
    <script src="/asset/js/plugins.js"></script>
    <!-- Owl Carousel Js -->
    <script src="/asset/js/owl.carousel.min.js"></script>
    <!-- Smoothscroll Js -->
    <script src="/asset/js/smoothscroll.min.js"></script>
    <!-- Custom Js -->
    <script src="/asset/js/main.js"></script>
</body>


</html>

