<x-guest-layout>
  <div id="wrapper" class="wrapper">

        <!-- Inne Page Banner Area Start Here -->
        <section class="inner-page-banner bg-common" data-bg-image="img/figure/inner-page-banner1.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumbs-area">
                            <h1>User Registration Page</h1>
                            <ul>
                                <li>
                                    <a href="index.html">Home</a>
                                </li>
                                <li>Register</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Inne Page Banner Area End Here -->
        <!-- Login Area Start Here -->
        <section class="login-page-wrap padding-top-80 padding-bottom-50">
            <div class="container">
                <div class="row gutters-60">
                    <div class="col-lg-12">
                        <div class="login-box-layout1">
                            <div class="section-heading heading-dark">
                                <h2 class="item-heading">REGISTRATION FORM</h2>
                            </div>
                            <form action="{{route('register')}}" method="POST" class="login-form">@csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="mb-3">Full Name</label>
                                        <input class="main-input-box" name="name" type="text" placeholder="enter full name" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="mb-3">Email Address</label>
                                        <input class="main-input-box" name="email" type="email" placeholder="enter email address" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="mb-3">Phone Number</label>
                                        <input class="main-input-box" name="phone" type="text" placeholder="enter phone number" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="mb-3">Password</label>
                                        <input class="main-input-box" name="password" type="password" placeholder="enter password" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="mb-3">Comfirm Password</label>
                                        <input class="main-input-box" name="password_confirmation" type="password" placeholder="comfirm password" required />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="checkbox checkbox-primary">
                                            <input id="checkbox1" type="checkbox">
                                            <label for="checkbox1">Remember Me</label>
                                        </div>
                                    </div>

                                </div>
                                <div class="btn-area">
                                    <button class="btn-fill btn-primary" type="submit" value="Login">Register<i class="flaticon-next"></i></button> <br><br>
                                    <span>Already have an account </span><a href="{{route('login')}}">Login</a>
                                </div>
                            </form>
                            {{-- <p style="text-align: center;">Or Sign In With</p>
                            <div class="login-box-social" style="text-align: center;">
                                <ul>
                                    <li><a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#" class="twitter"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a></li>
                                    <li><a href="#" class="google"><i class="fab fa-google"></i></a></li>
                                </ul>
                            </div> --}}
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- Login Area End Here -->

    </div>
</x-guest-layout>
