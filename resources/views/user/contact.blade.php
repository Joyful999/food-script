<x-app-layout>
     <div id="wrapper" class="wrapper">

        <!-- Inne Page Banner Area Start Here -->
         <section class="inner-page-banner bg-common" data-bg-image="img/figure/inner-page-banner1.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumbs-area">
                            <h1>Contact With Us</h1>
                            <ul>
                                <li>
                                    <a href="index.html">Home</a>
                                </li>
                                <li>Contact</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Inne Page Banner Area End Here -->
        <!-- Category Area Start Here -->
       <section class="contact-page-wrap">
            <div class="contact-box-left">
                <div class="container">
                    <div class="section-heading heading-dark">
                        <h3 class="item-heading-big">Contact Us</h3>
                    </div>

                    <div class="contact-address">
                        <ul>

                            <li>
                                <div class="item-icon"><i class="far fa-envelope"></i></div>
                                lemabarijoyful@gmail.come
                            </li>
                            <li>
                                <div class="item-icon"><i class="fas fa-phone"></i></div>
                                +234 907 901 7040
                            </li>

                        </ul>
                    </div>
                    <div class="section-heading heading-dark">
                        <h3 class="item-heading-big">Send Us a Message</h3>
                    </div>
                    <form action="{{route('user.contact-us')}}" method="POST" class="contact-form-box">@csrf
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="text" placeholder="Name " value="{{Auth::user()->name}}" class="form-control" required name="name" data-error="Name field is required"
                                    required>
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="email" placeholder="E-mail " value="{{Auth::user()->email}}" class="form-control" required name="email" data-error="E-mail field is required"
                                    required>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="col-12 form-group">
                                <textarea placeholder="Type your text" class="textarea form-control" name="message" id="form-message"
                                    rows="7" cols="20" data-error="Message field is required" required></textarea>
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="col-12 form-group mb-0 mt-3">
                                <button type="submit" class="item-btn">SUBMIT MESSAGE</button>
                            </div>
                            <div class="form-response"></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="contact-box-right">
                <div class="google-map-wrap-layout1">
                    <iframe src="https://maps.google.com/maps?q=102.90.101.145&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=&amp;output=embed"></iframe>
                </div>
            </div>
        </section>
        <!-- Category Area End Here -->

    </div>
</x-app-layout>
