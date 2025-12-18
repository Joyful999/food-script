<x-app-layout>
     <section class="inner-page-banner bg-common" data-bg-image="/asset/img/figure/inner-page-banner1.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumbs-area">
                            <h1>Single Recipe</h1>
                            <ul>
                                <li>
                                    <a href="index.html">Home</a>
                                </li>
                                <li>Recipe Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Inne Page Banner Area End Here -->
        <!-- Single Recipe With Sidebar Area Start Here -->
        <section class="single-recipe-wrap-layout1 padding-top-74 padding-bottom-50">
            <div class="container">
                <div class="row gutters-60">
                    <div class="col-lg-8">
                        <div class="single-recipe-layout1">
                            <div class="ctg-name">{{ $recipe->category->name }}</div>
                            <h2 class="item-title">{{ $recipe->title }}</h2>
                            <div class="row mb-4">
                                <div class="col-xl-9 col-12">
                                    <ul class="entry-meta">
                                        @foreach($recipe->types as $type)
                                        <li class="single-meta"><a href="#"><i class="far fa-calendar-alt"></i>{{ $recipe->created_at }}</a></li>
                                        <li class="single-meta"><a href="#"><i class="fas fa-user"></i>{{ $type->name }}</a></li>
                                                 @endforeach
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                
                            </div>
                            <div class="item-figure">
                                <img src="{{ asset('image/' . $recipe->image) }}" style="width: 700px; height: 500px;" alt="Product">
                            </div>
                            <div class="item-feature">
                                <ul>
                                    <li>
                                        <div class="feature-wrap">
                                            <div class="media">
                                                <div class="feature-icon">
                                                    <i class="far fa-clock"></i>
                                                </div>
                                                <div class="media-body space-sm">
                                                    <div class="feature-title">PREP TIME</div>
                                                    <div class="feature-sub-title">{{ $recipe->cook_time }} Mins</div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="feature-wrap">
                                            <div class="media">
                                                <div class="feature-icon">
                                                    <i class="fas fa-utensils"></i>
                                                </div>
                                                <div class="media-body space-sm">
                                                    <div class="feature-title">COOK TIME</div>
                                                    <div class="feature-sub-title">{{ $recipe->cook_time }} Mins</div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="feature-wrap">
                                            <div class="media">
                                                <div class="feature-icon">
                                                    <i class="fas fa-users"></i>
                                                </div>
                                                <div class="media-body space-sm">
                                                    <div class="feature-title">SERVING</div>
                                                    <div class="feature-sub-title">3 People</div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                            <p class="item-description">{{ $recipe->description }}</p>

                            <div class="making-elements-wrap">
                                <div class="row">
                                    <div class="col-xl-6 col-12">
                                        <div class="ingridients-wrap">
                                            <h3 class="item-title"><i class="fas fa-list-ul"></i>Ingridients</h3>

                                            @foreach($recipe->ingredients as $ingredient)
                                            <div class="checkbox checkbox-primary">
                                                <input id="checkbox1" type="checkbox">
                                                <label for="checkbox1">{{ $ingredient->name }}</label>
                                            </div>
                                            @endforeach

                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="direction-wrap-layout1">
                                <div class="section-heading heading-dark">
                                    <h2 class="item-heading">DIRECTIONS</h2>
                                </div>

                                @foreach($recipe->directions->sortBy('step_number') as $direction)
                                <div class="direction-box-layout1">
                                    <div class="item-figure">
                                        <img src="{{ asset('image/' . $recipe->image) }}" style="width: 100px; height: 100px;" alt="DIRECTIONS">
                                    </div>
                                    <div class="item-content">

                                        {{-- <div class="serial-number"></div> --}}
                                        <p>{{ $direction->step }}</p>
                                    </div>
                                </div>
                                @endforeach


                            </div>

                        </div>
                    </div>
                    <div class="col-lg-4 sidebar-widget-area sidebar-break-md">
                        <div class="widget">
                            <div class="section-heading heading-dark">
                                <h3 class="item-heading">LATEST RECIPES</h3>
                            </div>
                            <div class="widget-latest">
                                @foreach ($recipes as $recipe )
                                <ul class="block-list">
                                    <li class="single-item">
                                        <div class="item-img">
                                            <a href="{{route('user.recipe-detail', $recipe->id)}}"><img src="{{ asset('image/' . $recipe->image) }}" style="width: 100px; height: 80px;" alt="Post"></a>
                                            <div class="count-number"></div>
                                        </div>
                                        <div class="item-content">
                                            <div class="item-ctg">{{ $recipe->category->name }}</div>
                                            <h4 class="item-title"><a href="{{route('user.recipe-detail', $recipe->id)}}">{{ $recipe->title }}</a></h4>
                                             @foreach($recipe->types as $type)
                                            <div class="item-post-by"><a href="single-blog.html"><i class="fas fa-user"></i><span>{{ $type->name }}</a></div>
                                                     @endforeach
                                        </div>
                                    </li>
                                </ul>
                                @endforeach
                            </div>
                        </div>

                        <div class="widget">
                            <div class="widget-newsletter-subscribe">
                                <h3>GET LATEST UPDATES</h3>
                                <p>Newsletter Subscribe</p>
                                <form action="{{route('user.subscribe')}}" method="POST" class="newsletter-subscribe-form"> @csrf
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
                        {{-- <div class="widget">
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
                        </div> --}}
                    </div>
                </div>
            </div>
        </section>
        <!-- Single Recipe With Sidebar Area End Here -->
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
</x-app-layout>
