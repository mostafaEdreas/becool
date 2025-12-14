<div class="tf-mini-cart-main">
    <div class="tf-mini-cart-sroll">
        <div class="tf-mini-cart-items">
            @foreach ($cart?->items ?? [] as $item)
                <div class="tf-mini-cart-item product-item {{$item->product_link}}" data-unique-class="{{$item->product_link}}">
                    <div class="tf-mini-cart-image">
                        <a href="{{LaravelLocalization::localizeUrl('product/'.$item->product_link)}}">
                            <img src="{{$item->product_main_image}}" alt="">
                        </a>
                    </div>
                    <div class="tf-mini-cart-info">
                        <a class="title link" href="{{LaravelLocalization::localizeUrl('product/'.$item->product_link)}}">{{$item->product_name}}</a>
                        <div class="price product-price fw-6">{{$item->product_net_price}} @lang('home.EGP')</div>
                        <div class="tf-mini-cart-btns">
                            <div class="wg-quantity small">
                                <span data-quantity="{{$item->quantity}}" data-stock_id="{{$item->product_stock_id}}" class="btn-quantity minus-btn">-</span>

                                <input type="text" name="number" class="quantity-input  product-quantity"  value="{{$item->quantity}}">
                                <!-- we will set quantity when click-->
                               <span data-quantity="{{$item->quantity}}" data-stock_id="{{$item->product_stock_id}}" class="btn-quantity plus-btn">+</span>

                            </div>
                            <div data-stock_id="{{$item->product_stock_id}}" class="tf-mini-cart-remove">@lang('home.remove')</div>
                        </div>
                    </div>
                </div>
           @endforeach
        </div>
        {{-- <div class="tf-minicart-recommendations">
            <div class="tf-minicart-recommendations-heading">
                <div class="tf-minicart-recommendations-title">@lang('home.You may also like')</div>
                <div class="sw-dots small style-2 cart-slide-pagination"></div>
            </div>
            <div dir="ltr" class="swiper tf-cart-slide">
                <div class="swiper-wrapper" >
                    <div class="swiper-slide">
                        <div class="tf-minicart-recommendations-item">
                            <div class="tf-minicart-recommendations-item-image">
                                <a href="product-detail.html">
                                    <img src="images/product/7.webp" alt="">
                                </a>
                            </div>
                            <div class="tf-minicart-recommendations-item-infos flex-grow-1">
                                <a class="title" href="product-detail.html">Haier 1.5 HP Cool</a>
                                <div class="price">19,500 EGP</div>
                            </div>
                            <div class="tf-minicart-recommendations-item-quickview">
                                <div class="btn-show-quickview quickview hover-tooltip">
                                    <span class="icon icon-view"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-minicart-recommendations-item">
                            <div class="tf-minicart-recommendations-item-image">
                                <a href="product-detail.html">
                                    <img src="images/product/6-1.webp" alt="">
                                </a>
                            </div>
                            <div class="tf-minicart-recommendations-item-infos flex-grow-1">
                                <a class="title" href="product-detail.html">Carrier Optimax Pro 1.5 HP Cool</a>
                                <div class="price">21,500 EGP</div>
                            </div>
                            <div class="tf-minicart-recommendations-item-quickview">
                                <div class="btn-show-quickview quickview hover-tooltip">
                                    <span class="icon icon-view"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
</div>
<div class="tf-mini-cart-bottom">
    <div class="tf-mini-cart-bottom-wrap">
        <div class="tf-cart-totals-discounts">
            <div class="tf-cart-total">@lang('home.subtotal')</div>
            <div id="sub-total-price" class="tf-totals-total-value fw-6">{{$cart?->net_total_price}}</div>
        </div>
          @if($shipping?->link)
        <div class="tf-cart-tax"><a href="{{LaravelLocalization::localizeUrl('page/'.$shipping?->link)}}">@lang('home.shipping')</a> @lang('home.calculated at checkout') </div>
           @endif
        <div class="tf-mini-cart-line"></div>
        <div class="tf-mini-cart-view-checkout">
            <a href="{{LaravelLocalization::localizeUrl('carts')}}" class="tf-btn btn-outline radius-3 link w-100 justify-content-center">@lang('home.View Cart')</a>
            <a href="{{LaravelLocalization::localizeUrl('checkout')}}" class="tf-btn btn-fill animate-hover-btn radius-3 w-100 justify-content-center"><span>@lang('home.checkout')</span></a>
        </div>
    </div>
</div>