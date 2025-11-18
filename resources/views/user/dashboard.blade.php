<x-app-layout>
     <!-- ScrollUp End Here -->
    <div id="wrapper" class="wrapper">

        <!-- Slider Area Start Here -->
        <section class="ranna-slider-area">
            <div class="container">
                <div class="rc-carousel nav-control-layout2" data-loop="true" data-items="30" data-margin="5"
                    data-autoplay="true" data-autoplay-timeout="5000" data-smart-speed="700" data-dots="false"
                    data-nav="true" data-nav-speed="false" data-r-x-small="1" data-r-x-small-nav="true"
                    data-r-x-small-dots="false" data-r-x-medium="1" data-r-x-medium-nav="true" data-r-x-medium-dots="false"
                    data-r-small="1" data-r-small-nav="true" data-r-small-dots="false" data-r-medium="1"
                    data-r-medium-nav="true" data-r-medium-dots="false" data-r-large="1" data-r-large-nav="true"
                    data-r-large-dots="false" data-r-extra-large="1" data-r-extra-large-nav="true"
                    data-r-extra-large-dots="false">
                    <div class="ranna-slider-content-layout1">
                        <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/slider/slide1-1.jpg" alt="Product"></a></figure>
                        <div class="item-content">
                            <span class="sub-title">SALAD</span>
                            <h2 class="item-title"><a href="single-recipe1.html">Italiano Salad Mixed</a></h2>
                            <ul class="item-rating">
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-empty"><i class="fas fa-star"></i></li>
                                <li><span>9<span> / 10</span></span> </li>
                            </ul>
                            <p>More off this less hello salamander lied porpoise much over tightly circa
                                outside crud mightily rigorouse. </p>
                            <ul class="entry-meta">
                                <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="ranna-slider-content-layout1">
                        <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/slider/slide1-2.jpg" alt="Product"></a></figure>
                        <div class="item-content">
                            <span class="sub-title">SALAD</span>
                            <h2 class="item-title"><a href="single-recipe1.html">Italiano Salad Mixed</a></h2>
                            <ul class="item-rating">
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-empty"><i class="fas fa-star"></i></li>
                                <li><span>9<span> / 10</span></span> </li>
                            </ul>
                            <p>More off this less hello salamander lied porpoise much over tightly circa
                                outside crud mightily rigorouse. </p>
                            <ul class="entry-meta">
                                <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="ranna-slider-content-layout1">
                        <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/slider/slide1-3.jpg" alt="Product"></a></figure>
                        <div class="item-content">
                            <span class="sub-title">SALAD</span>
                            <h2 class="item-title"><a href="single-recipe1.html">Italiano Salad Mixed</a></h2>
                            <ul class="item-rating">
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-fill"><i class="fas fa-star"></i></li>
                                <li class="star-empty"><i class="fas fa-star"></i></li>
                                <li><span>9<span> / 10</span></span> </li>
                            </ul>
                            <p>More off this less hello salamander lied porpoise much over tightly circa
                                outside crud mightily rigorouse. </p>
                            <ul class="entry-meta">
                                <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Slider Area End Here -->
        <!-- Random Recipe Start Here -->
        <section class="padding-bottom-18">
            <div class="container">
                <div class="section-heading heading-dark">
                    <h2 class="item-heading">POPULAR RECIPES</h2>
                </div>

                <div class="row">
                    @foreach ($popularRecipes as $recipe )
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="product-box-layout1">

                            <figure class="item-figure"><a href="{{route('user.recipe-detail', $recipe->id)}}"><img src="{{ asset('image/' . $recipe->image) }}" style="width: 500px; height: 300px;"
                                alt="Product"></a></figure>
                                <div class="item-content">
                                        <span class="sub-title">{{ $recipe->category->name }}</span>
                                        <h3 class="item-title"><a href="{{route('user.recipe-detail', $recipe->id)}}">{{ $recipe->title }}</a></h3>
                                        {{-- <ul class="item-rating">
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-empty"><i class="fas fa-star"></i></li>
                                            <li><span>9<span> / 10</span></span> </li>
                                        </ul> --}}
                                        <ul class="entry-meta">
                                            <li><a href="#"><i class="fas fa-clock"></i>{{ $recipe->cook_time }} Mins</a></li>
                                             @foreach($recipe->types as $type)
                                            <li><a href="#"><i class="fas fa-user"></i>{{ $type->name }}</a></li>
                                            @endforeach
                                            {{-- <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li> --}}
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
        </section>
        <!-- Random Recipe End Here -->
        <!-- Trending Recipe Start Here -->
        <section class="padding-bottom-45">
            <div class="container">
                <div class="row gutters-60">
                    <div class="col-lg-8">
                        <div class="section-heading heading-dark">
                            <h2 class="item-heading">TRENDING RECIPES</h2>
                        </div>
                        <div class="row">
                            {{-- <div class="col-12">
                                <div class="product-box-layout1">
                                    <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/product/product4.jpg"
                                                alt="Product"></a></figure>
                                    <div class="item-content">
                                        <span class="sub-title">PASTA</span>
                                        <h2 class="item-title"><a href="single-recipe1.html">Chanterelle and Porcini
                                                Mushroom Recipes</a></h2>
                                        <ul class="item-rating">
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-empty"><i class="fas fa-star"></i></li>
                                            <li><span>9<span> / 10</span></span> </li>
                                        </ul>
                                        <p>More off this less hello salamander lied porpoise much over tightly circa
                                            horse taped so innocuously side crud mightily rigorous plot life. New homes
                                            in particular are subject.</p>
                                        <ul class="entry-meta">
                                            <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                            <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                            <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div> --}}
                            @foreach($trendingRecipes as $recipe)
                            <div class="col-md-6 col-sm-6 col-12">
                                <div class="product-box-layout1">
                                    <figure class="item-figure"><a href="{{route('user.recipe-detail', $recipe->id)}}"><img src="{{ asset('image/' . $recipe->image) }}" style="width: 400px; height: 300px;"
                                                alt="Product"></a></figure>
                                    <div class="item-content">
                                        <span class="sub-title">{{ $recipe->category->name }}</span>
                                        <h3 class="item-title"><a href="{{route('user.recipe-detail', $recipe->id)}}">{{ $recipe->title }}</a></h3>
                                        {{-- <ul class="item-rating">
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-empty"><i class="fas fa-star"></i></li>
                                            <li><span>9<span> / 10</span></span> </li>
                                        </ul> --}}

                                        <ul class="entry-meta">
                                            <li><a href="#"><i class="fas fa-clock"></i>{{ $recipe->cook_time }} Mins</a></li>
                                             @foreach($recipe->types as $type)
                                            <li><a href="#"><i class="fas fa-user"></i><span>{{ $type->name }}</span></a></li>
                                             @endforeach
                                            {{-- <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li> --}}
                                        </ul>
                                    </div>
                                </div>
                            </div>
                           @endforeach
                        </div>
                        <div class="ranna-ad-box">
                         <div class="section-heading heading-dark">
                            <h2 class="item-heading">Cook Smarter, Not Harder!</h2>
                         </div>
                         <div class="section-headin heading-dark">
                            <h4 class="item-headin">Discover the magic of effortless cooking with our AI <span style=" color: red;"> Recipe Generator</span>  and Smart<span style="color: red;"> Meal Planner.</span>
No more guessing what to cook—just tell us what you have, and we’ll serve you a delicious recipe in seconds!</h4>
                         </div>
                         <div class="section-heading heading-dark">
                            <h2 class="item-heading">Ready to transform your kitchen experience?</h2>
                         </div>
                         <div class="section-headin heading-dark">
                             <h4 class="item-headin">Try our <span style="color: red;">Recipe Generator</span>  and <span style="color: red;">Meal Planner</span>  today — it’s like having a chef and nutritionist in your pocket.</h4>
                         </div>

                         <div class="widget">
                            <div class="widget-newsletter-subscribe">

                                {{-- <form > --}}
                                    <a href="{{route('user.pro-feature')}}" class="newsletter-subscribe-form">

                                        <div class="form-group mb-none">
                                            <button type="submit" class="item-btn">RECIPE GENERATOR</button>
                                            
                                        </div>
                                    </a>
                                {{-- </form> --}}
                            </div>
                        </div>

                        </div>
                    </div>
                    <div class="col-lg-4 sidebar-widget-area sidebar-break-md">
                        <div class="widget">
                            <div class="section-heading heading-dark">
                                <h3 class="item-heading"> About FoodScript</h3>
                            </div>
                            <div class="widget-about">
                                <figure class="author-figure"><img src="/asset/img/my logo2.png" alt="about"></figure>
                                <h3 class="item-heading"> Welcome to FoodScript – Your Ultimate Recipe Companion!</h3>
                                {{-- <figure class="author-signature"><img src="/asset/img/figure/signature.png" alt="about"></figure> --}}
                                <p>At FoodScript, we believe that great food starts with simple ingredients and
                                     a little inspiration. Whether you're craving quick weekday meals, trending
                                     recipes from around the world, or exploring creative digital dishes, we've got you covered.</p>
                            </div>
                        </div>
                        {{-- <div class="widget">
                            <div class="section-heading heading-dark">
                                <h3 class="item-heading">SUBSCRIBE &amp; FOLLOW</h3>
                            </div>
                            <div class="widget-follow-us">
                                <ul>
                                    <li class="single-item"><a href="#"><i class="fab fa-facebook-f"></i>LIKE ME ON</a></li>
                                    <li class="single-item"><a href="#"><i class="fab fa-twitter"></i>LIKE ME</a></li>
                                    <li class="single-item"><a href="#"><i class="fab fa-linkedin-in"></i>LIKE ME</a></li>
                                    <li class="single-item"><a href="#"><i class="fab fa-pinterest-p"></i>LIKE ME</a></li>
                                    <li class="single-item"><a href="#"><i class="fab fa-instagram"></i>LIKE ME</a></li>
                                    <li class="single-item"><a href="#"><i class="fab fa-youtube"></i>Subscribe</a></li>
                                </ul>
                            </div>
                        </div> --}}
                        <div class="widget">
                            <div class="section-heading heading-dark">
                                <h3 class="item-heading">FAST RECIPES</h3>
                                <h5 class="item-heading">For busy workers or students</h5>
                            </div>
                            @foreach($fastRecipes as $recipe)
                            <div class="widget-latest">
                                <ul class="block-list">
                                    <li class="single-item">
                                        <div class="item-img">
                                            <a href="{{route('user.recipe-detail', $recipe->id)}}"><img src="{{ asset('image/' . $recipe->image) }}" style="width: 150px; height: 100px;"  alt="Post"></a>
                                            <div class="count-number"></div>
                                        </div>
                                        <div class="item-content">
                                            <div class="item-ctg">{{ $recipe->category->name }}</div>
                                            <h4 class="item-title"><a href="{{route('user.recipe-detail', $recipe->id)}}">{{ $recipe->title }}</a></h4>
                                             @foreach($recipe->types as $type)
                                            <div class="item-post-by"><a href="single-blog.html"><i class="fas fa-user"></i>{{ $type->name }}</a></div>
                                             @endforeach
                                             <div> <i class="fas fa-clock item-ctg"></i> {{ $recipe->cook_time }} Mins</div>
                                        </div>
                                    </li>
{{-- <li><a href="#"><i class="fas fa-clock"></i>{{ $recipe->cook_time }} Mins</a></li> --}}
                            </div>
                            @endforeach
                        </div>
                        {{-- <div class="widget">
                            <div class="widget-ad">
                                <a href="#"><img src="/asset/img/figure/figure2.jpg" alt="Ad" class="img-fluid"></a>
                            </div>
                        </div> --}}
                        <div class="widget">
                            <div class="section-heading heading-dark">
                                <h3 class="item-heading">CATEGORIES</h3>
                            </div>
                            @foreach ($categories as $category)

                            <div class="widget-categories">
                                <ul>
                                    <li>
                                        <a href="#">{{$category->name}}
                                            {{-- <span>25</span> --}}
                                        </a>
                                    </li>

                                </ul>
                            </div>
                            @endforeach
                        </div>
                        <div class="widget">
                            <div class="widget-newsletter-subscribe">
                                <h3>GET LATEST UPDATES</h3>
                                <p>Newsletter Subscribe</p>
                                <form action="{{route('user.subscribe')}}" method="POST" class="newsletter-subscribe-form">@csrf
                                    <div class="form-group">
                                        <input type="email" placeholder="your e-mail address" class="form-control" name="email"
                                            data-error="E-mail field is required" required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                    <div class="form-group mb-none">
                                        <button type="submit" class="item-btn">SUBSCRIBE</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Trending Recipe End Here -->
        <!-- Editor’s Choice Start Here -->
        <section class="padding-bottom-45">
            <div class="container">
                <div class="section-heading heading-dark">
                    <h2 class="item-heading">DIGITAL RECIPE</h2>
                    <h4 class="item-heading">For remote workers or online students or late-night coders/freelancers</h4>
                </div>
                <div class="row">
                     @foreach($digitalRecipes as $recipe)
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="product-box-layout2">
                            <figure class="item-figure"><a href="{{route('user.recipe-detail', $recipe->id)}}"><img src="{{ asset('image/' . $recipe->image) }}" style="width: 500px; height: 300px;"
                                        alt="Product"></a></figure>
                            <div class="item-content">
                                <span class="sub-title">{{ $recipe->category->name }}</span>
                                <h3 class="item-title"><a href="{{route('user.recipe-detail', $recipe->id)}}">{{ $recipe->title }}</a></h3>
                                {{-- <ul class="item-rating">
                                    <li class="star-fill"><i class="fas fa-star"></i></li>
                                    <li class="star-fill"><i class="fas fa-star"></i></li>
                                    <li class="star-fill"><i class="fas fa-star"></i></li>
                                    <li class="star-fill"><i class="fas fa-star"></i></li>
                                    <li class="star-empty"><i class="fas fa-star"></i></li>
                                    <li><span>9<span> / 10</span></span> </li>
                                </ul> --}}
                                <ul class="entry-meta">
                                    <li><a href="#"><i class="fas fa-clock"></i>{{ $recipe->cook_time }} Mins</a></li>
                                    @foreach($recipe->types as $type)
                                    <li><a href="#"><i class="fas fa-user"></i>{{ $type->name }}</span></a></li>
                                    @endforeach
                                    {{-- <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li> --}}
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- Editor’s Choice End Here -->
        <!-- Popular Recipe Start Here -->
        {{-- <section class="padding-bottom-45">
            <div class="container">
                <div class="row gutters-60">
                    <div class="col-lg-8">
                        <div class="section-heading heading-dark">
                            <h2 class="item-heading">POPULAR RECIPES</h2>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="product-box-layout3">
                                    <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/product/product14.jpg"
                                                alt="Product"></a></figure>
                                    <div class="item-content">
                                        <span class="sub-title">BREAKFAST</span>
                                        <h3 class="item-title"><a href="single-recipe1.html">Asian Chicken Noodles</a></h3>
                                        <ul class="item-rating">
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-empty"><i class="fas fa-star"></i></li>
                                            <li><span>9<span> / 10</span></span> </li>
                                        </ul>
                                        <p>Pro sint falli definitiones noel ei verear intellegatpri civibus
                                            consequat efficiantue.Vestibulum ante ipsum primis in fau
                                            cibus orci luctus et ultrices posuere cubilia Curae; Nunc
                                            mattis turpis id aliquet.</p>
                                        <ul class="entry-meta">
                                            <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                            <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                            <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="product-box-layout3">
                                    <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/product/product15.jpg"
                                                alt="Product"></a></figure>
                                    <div class="item-content">
                                        <span class="sub-title">SEA FOOD</span>
                                        <h3 class="item-title"><a href="single-recipe1.html">Italiano Salad Mixed</a></h3>
                                        <ul class="item-rating">
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-empty"><i class="fas fa-star"></i></li>
                                            <li><span>9<span> / 10</span></span> </li>
                                        </ul>
                                        <p>Pro sint falli definitiones noel ei verear intellegatpri civibus
                                            consequat efficiantue.Vestibulum ante ipsum primis in fau
                                            cibus orci luctus et ultrices posuere cubilia Curae; Nunc
                                            mattis turpis id aliquet.</p>
                                        <ul class="entry-meta">
                                            <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                            <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                            <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="product-box-layout3">
                                    <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/product/product16.jpg"
                                                alt="Product"></a></figure>
                                    <div class="item-content">
                                        <span class="sub-title">SALAD</span>
                                        <h3 class="item-title"><a href="single-recipe1.html">Maxican Dessert</a></h3>
                                        <ul class="item-rating">
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-empty"><i class="fas fa-star"></i></li>
                                            <li><span>9<span> / 10</span></span> </li>
                                        </ul>
                                        <p>Pro sint falli definitiones noel ei verear intellegatpri civibus
                                            consequat efficiantue.Vestibulum ante ipsum primis in fau
                                            cibus orci luctus et ultrices posuere cubilia Curae; Nunc
                                            mattis turpis id aliquet.</p>
                                        <ul class="entry-meta">
                                            <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                            <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                            <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="d-lg-block d-xl-none col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="product-box-layout3">
                                    <figure class="item-figure"><a href="single-recipe1.html"><img src="/asset/img/product/product14.jpg"
                                                alt="Product"></a></figure>
                                    <div class="item-content">
                                        <span class="sub-title">BREAKFAST</span>
                                        <h3 class="item-title"><a href="single-recipe1.html">Asian Chicken Noodles</a></h3>
                                        <ul class="item-rating">
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-fill"><i class="fas fa-star"></i></li>
                                            <li class="star-empty"><i class="fas fa-star"></i></li>
                                            <li><span>9<span> / 10</span></span> </li>
                                        </ul>
                                        <p>Pro sint falli definitiones noel ei verear intellegatpri civibus
                                            consequat efficiantue.Vestibulum ante ipsum primis in fau
                                            cibus orci luctus et ultrices posuere cubilia Curae; Nunc
                                            mattis turpis id aliquet.</p>
                                        <ul class="entry-meta">
                                            <li><a href="#"><i class="fas fa-clock"></i>15 Mins</a></li>
                                            <li><a href="#"><i class="fas fa-user"></i>by <span>John Martin</span></a></li>
                                            <li><a href="#"><i class="fas fa-heart"></i><span>02</span> Likes</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 sidebar-widget-area sidebar-break-md">
                        <div class="widget">
                            <div class="section-heading heading-dark">
                                <h3 class="item-heading">FEATURED ARTICLE</h3>
                            </div>
                            <div class="widget-featured-feed">
                                <div class="rc-carousel nav-control-layout1" data-loop="true" data-items="3"
                                    data-margin="5" data-autoplay="true" data-autoplay-timeout="5000" data-smart-speed="700"
                                    data-dots="false" data-nav="true" data-nav-speed="false" data-r-x-small="1"
                                    data-r-x-small-nav="true" data-r-x-small-dots="false" data-r-x-medium="1"
                                    data-r-x-medium-nav="true" data-r-x-medium-dots="false" data-r-small="1"
                                    data-r-small-nav="true" data-r-small-dots="false" data-r-medium="1"
                                    data-r-medium-nav="true" data-r-medium-dots="false" data-r-large="1"
                                    data-r-large-nav="true" data-r-large-dots="false" data-r-extra-large="1"
                                    data-r-extra-large-nav="true" data-r-extra-large-dots="false">
                                    <div class="featured-box-layout1">
                                        <div class="item-img">
                                            <img src="/asset/img/product/product17.jpg" alt="Brand" class="img-fluid">
                                        </div>
                                        <div class="item-content">
                                            <span class="ctg-name">BREAKFAST</span>
                                            <h4 class="item-title"><a href="single-recipe1.html">Baked Garlic Prawn</a></h4>
                                            <p>Definitiones noel ei verear intelle
                                                gatpri civibus consequat area
                                                refund efficiantue.</p>
                                        </div>
                                    </div>
                                    <div class="featured-box-layout1">
                                        <div class="item-img">
                                            <img src="/asset/img/product/product18.jpg" alt="Brand" class="img-fluid">
                                        </div>
                                        <div class="item-content">
                                            <span class="ctg-name">DINNER</span>
                                            <h4 class="item-title"><a href="single-recipe1.html">Baked Garlic Prawn</a></h4>
                                            <p>Definitiones noel ei verear intelle
                                                gatpri civibus consequat area
                                                refund efficiantue.</p>
                                        </div>
                                    </div>
                                    <div class="featured-box-layout1">
                                        <div class="item-img">
                                            <img src="/asset/img/product/product19.jpg" alt="Brand" class="img-fluid">
                                        </div>
                                        <div class="item-content">
                                            <span class="ctg-name">SALAD</span>
                                            <h4 class="item-title"><a href="single-recipe1.html">Baked Garlic Prawn</a></h4>
                                            <p>Definitiones noel ei verear intelle
                                                gatpri civibus consequat area
                                                refund efficiantue.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="widget">
                            <div class="section-heading heading-dark">
                                <h3 class="item-heading">POPULAR TAGS</h3>
                            </div>
                            <div class="widget-tag">
                                <ul>
                                    <li>
                                        <a href="#">DESERT</a>
                                    </li>
                                    <li>
                                        <a href="#">CAKE</a>
                                    </li>
                                    <li>
                                        <a href="#">BREAKFAST</a>
                                    </li>
                                    <li>
                                        <a href="#">BURGER</a>
                                    </li>
                                    <li>
                                        <a href="#">DINNER</a>
                                    </li>
                                    <li>
                                        <a href="#">PIZZA</a>
                                    </li>
                                    <li>
                                        <a href="#">SEA FOOD</a>
                                    </li>
                                    <li>
                                        <a href="#">SALAD</a>
                                    </li>
                                    <li>
                                        <a href="#">JUICE</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        <!-- Popular Recipe End Here -->
        <!-- Instagram Start Here -->
        <section class="instagram-feed-wrap">
            <div class="instagram-feed-title"><a href="#"><i class="fab fa-instagram"></i>Photo Gallery</a></div>
            <ul class="instagram-feed-figure">
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure1.jpg" alt="Social"></a>
                </li>
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure2.jpg" alt="Social"></a>
                </li>
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure3.jpg" alt="Social"></a>
                </li>
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure4.jpg" alt="Social"></a>
                </li>
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure5.jpg" alt="Social"></a>
                </li>
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure6.jpg" alt="Social"></a>
                </li>
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure7.jpg" alt="Social"></a>
                </li>
                <li>
                    <a href="#"><img src="/asset/img/social-figure/social-figure8.jpg" alt="Social"></a>
                </li>
            </ul>
        </section>
        <!-- Instagram End Here -->

    </div>
    <!-- Search Box Start Here -->
    <div id="search" class="search-wrap">
        <button type="button" class="close">×</button>
        <form class="search-form">
            <input type="search" id="ooooo" value="" placeholder="Type here........" />
            <button type="submit" class="search-btn"><i class="flaticon-search"></i></button>
        </form>
    </div>
    <!-- Search Box End Here -->
</x-app-layout>
