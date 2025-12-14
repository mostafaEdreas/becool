        <!-- default -->
        <section class="flat-spacing-4 pt_0">
            <div class="tf-main-product section-image-zoom">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="tf-product-media-wrap sticky-top">
                                <div class="thumbs-slider">
                                    <div dir="ltr" class="swiper tf-product-media-thumbs other-image-zoom" data-direction="vertical">
                                        <div class="swiper-wrapper stagger-wrap">
                                            <!-- main -->
                                            <div class="swiper-slide stagger-item" data-color="main">
                                                <div class="item">
                                                    <img class="lazyload" data-src="{{$product->main_image_source}}" src="{{$product->main_image_source}}" alt="img-product">
                                                </div>
                                            </div>
                                            @if ($product->second_image)
                                                <div class="swiper-slide stagger-item" data-color="main">
                                                    <div class="item">
                                                        <img class="lazyload" data-src="{{$product->second_image_source}}" src="{{$product->second_image_source}}" alt="img-product">
                                                    </div>
                                                </div>
                                            @endif
                                            @foreach ($product->images as  $image)
                                                <div class="swiper-slide stagger-item" data-color="main">
                                                    <div class="item">
                                                        <img class="lazyload" data-src="{{$image->image_source}}" src="{{$image->image_source}}" alt="img-product">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div dir="ltr" class="swiper tf-product-media-main" id="gallery-swiper-started">
                                        <div class="swiper-wrapper" >
                                            <!-- main -->
                                            <div class="swiper-slide" data-color="main">
                                                <div class="item" >
                                                    <img class="tf-image-zoom lazyload"  data-src="{{$product->main_image_source}}" src="{{$product->main_image_source}}" alt="">
                                                </div>
                                            </div>
                                            @if ($product->second_image)
                                                <div class="swiper-slide" data-color="main">
                                                    <div class="item">
                                                        <img class="tf-image-zoom lazyload"  data-src="{{$product->second_image_source}}" src="{{$product->second_image_source}}" alt="">
                                                    </div>
                                                </div>
                                            @endif
                                            @foreach ($product->images as  $image)
                                                <div class="swiper-slide" data-color="main">
                                                    <div  class="item">
                                                        <img class="tf-image-zoom lazyload"  data-src="{{$image->image_source}}" src="{{$image->image_source}}" alt="">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="swiper-button-next button-style-arrow thumbs-next"></div>
                                        <div class="swiper-button-prev button-style-arrow thumbs-prev"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tf-product-info-wrap position-relative">
                                <div class="tf-zoom-main"></div>
                                <div class="tf-product-info-list other-image-zoom">
                                    <div class="tf-product-info-title">
                                        <h5>{{$product->name}}</h5>
                                         <h6>{{$product->code}}</h6>
                                    </div>
                                    @if ($salesCount > 0)
                                        <div class="tf-product-info-badges">
                                            <div class="badges">@lang('home.bestSeller')</div>
                                            <div class="product-status-content">
                                                <i class="icon-lightning"></i>
                                                <p class="fw-6">@lang('home.Selling fast! people have this in their carts',['count' ,$salesCount])</p>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="tf-product-info-price">
                                        <div class="price-on-sale">{{$product->net_price}} @lang('home.EGP')</div>
                                        @if ($product->discount)
                                            <div class="compare-at-price">{{$product->price}} @lang('home.EGP')</div>
                                            <div class="badges-on-sale"><span>{{$product->discount_percentage}}</span>% @lang('home.off')</div>
                                        @endif
                                    </div>
                                    <div class="tf-product-info-liveview">
                                      {{-- {!! $product->text !!} --}}
                                    </div>
                                    <div class="tf-product-info-attr">
                                        <div class="tf-grid-layout tf-col-2">
                                            @foreach($product->stock?->values as $value)
                                                <div class="attribute d-flex justify-content-between">
                                                    <div class="attr-title">
                                                        {{ $value->attribute_name }}
                                                    </div>
                                                    <div class="attr-name">
                                                       
                                                            {{ $value->value_name }}
                                                       
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @if ($product->discount)
                                    <div class="tf-product-info-countdown">
                                        <div class="countdown-wrap">
                                            <div class="countdown-title">
                                                <i class="icon-time tf-ani-tada"></i>
                                                <p>@lang('home.HURRY UP! SALE ENDS IN')</p>
                                            </div>
                                            <div class="tf-countdown style-1">
                                                                                        {{-- to get the seconds from now to discount end date --}}
                                                <div class="js-countdown" data-timer="{{\Carbon\Carbon::now()->diffInSeconds(\Carbon\Carbon::parse($product->discount_end_date))}}" data-labels="Days :,Hours :,Mins :,Secs"></div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="tf-product-info-quantity">
                                        <div class="quantity-title fw-6">@lang('home.quantity')</div>
                                        <div class="wg-quantity">
                                            <span class="btn-quantity btn-decrease">-</span>
                                            <input type="text" id="quantity-in-datails" class="quantity-product" name="number" value="1">
                                            <span class="btn-quantity btn-increase">+</span>
                                        </div>
                                    </div>
                                    <div class="tf-product-info-buy-button">
                                        <form class="">
                                            <a href="javascript:void(0);" data-stock_id="{{$product->stock_id}}"class="tf-btn btn-fill justify-content-center fw-6 fs-16 flex-grow-1 animate-hover-btn btn-add-to-cart anc-add-to-cart-in-details" id=""><span>@lang('home.Add to Cart') -&nbsp;</span><span class="tf-qty-price total-price">{{$product->net_price}} @lang('home.EGP')</span></a>
                                            <a href="javascript:void(0);" data-stock_id="{{$product->stock_id}}" class="tf-product-btn-wishlist hover-tooltip box-icon bg_white wishlist btn-icon-action {{Helper::ifNotInWishlist($product->stock_id) ? 'add-to-wishlist' :'remove-from-wishlist active'}}">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">@lang('home.Add To Wishlist')</span>
                                                <span class="icon icon-delete"></span>
                                            </a>
                                        </form>
                                    </div>
                                    <div class="tf-product-info-extra-link">

                                        {{-- <a href="#delivery_return" data-bs-toggle="modal" class="tf-product-extra-icon">
                                            <div class="icon">
                                                <svg class="d-inline-block" xmlns="http://www.w3.org/2000/svg" width="22" height="18" viewBox="0 0 22 18" fill="currentColor"><path d="M21.7872 10.4724C21.7872 9.73685 21.5432 9.00864 21.1002 8.4217L18.7221 5.27043C18.2421 4.63481 17.4804 4.25532 16.684 4.25532H14.9787V2.54885C14.9787 1.14111 13.8334 0 12.4255 0H9.95745V1.69779H12.4255C12.8948 1.69779 13.2766 2.07962 13.2766 2.54885V14.5957H8.15145C7.80021 13.6052 6.85421 12.8936 5.74468 12.8936C4.63515 12.8936 3.68915 13.6052 3.33792 14.5957H2.55319C2.08396 14.5957 1.70213 14.2139 1.70213 13.7447V2.54885C1.70213 2.07962 2.08396 1.69779 2.55319 1.69779H9.95745V0H2.55319C1.14528 0 0 1.14111 0 2.54885V13.7447C0 15.1526 1.14528 16.2979 2.55319 16.2979H3.33792C3.68915 17.2884 4.63515 18 5.74468 18C6.85421 18 7.80021 17.2884 8.15145 16.2979H13.423C13.7742 17.2884 14.7202 18 15.8297 18C16.9393 18 17.8853 17.2884 18.2365 16.2979H21.7872V10.4724ZM16.684 5.95745C16.9494 5.95745 17.2034 6.08396 17.3634 6.29574L19.5166 9.14894H14.9787V5.95745H16.684ZM5.74468 16.2979C5.27545 16.2979 4.89362 15.916 4.89362 15.4468C4.89362 14.9776 5.27545 14.5957 5.74468 14.5957C6.21392 14.5957 6.59575 14.9776 6.59575 15.4468C6.59575 15.916 6.21392 16.2979 5.74468 16.2979ZM15.8298 16.2979C15.3606 16.2979 14.9787 15.916 14.9787 15.4468C14.9787 14.9776 15.3606 14.5957 15.8298 14.5957C16.299 14.5957 16.6809 14.9776 16.6809 15.4468C16.6809 15.916 16.299 16.2979 15.8298 16.2979ZM18.2366 14.5957C17.8853 13.6052 16.9393 12.8936 15.8298 12.8936C15.5398 12.8935 15.252 12.943 14.9787 13.04V10.8511H20.0851V14.5957H18.2366Z"></path></svg>
                                            </div>
                                            <div class="text fw-6">Delivery & Return</div>
                                        </a> --}}
                                        {{-- <a href="#share_social" data-bs-toggle="modal" class="tf-product-extra-icon">
                                            <div class="icon">
                                                <i class="icon-share"></i>
                                            </div>
                                            <div class="text fw-6">@lang('home.share')</div>
                                        </a> --}}
                                    </div>
                                    <div class="tf-product-info-delivery-return">
                                    {{--<div class="row">
                                            <div class="col-xl-6 col-12">
                                                <div class="tf-product-delivery">
                                                    <div class="icon">
                                                        <i class="icon-delivery-time"></i>
                                                    </div>
                                                    <p> {{ config('site_shipping_details') }} </p>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-12">
                                                <div class="tf-product-delivery mb-0">
                                                    <div class="icon">
                                                        <i class="icon-return-order"></i>
                                                    </div>
                                                    <p> {{ config('site_return_details') }} </p>
                                                </div>
                                            </div>
                                        </div>--}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>