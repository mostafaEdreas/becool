
    <div class="card-product style-8 border-0 bg_grey-14 lg">
        <div class="card-product-wrapper">
            <a href="{{LaravelLocalization::localizeUrl('product/'.$cartProduct->link)}}" class="product-img">
                <img class="lazyload img-product" data-src="{{$cartProduct->main_image_source}}" src="{{$cartProduct->main_image_source}}" alt="image-product">
                <img class="lazyload img-hover" data-src="{{$cartProduct->second_image_source}}" src="{{$cartProduct->second_image_source}}" alt="image-product">
            </a>
            <div class="list-product-btn absolute-2">
                
                @if($cartProduct->available > 0)
                    <a href="javascript:void(0);" data-stock_id="{{$cartProduct->stock_id}}" data-bs-toggle="modal" class="box-icon bg_white quick-add tf-btn-loading anc-add-to-cart">
                        <span class="icon icon-bag"></span>
                        <span class="tooltip"> @lang('home.Add to Cart') </span>
                    </a>
                @else
                    <a href="javascript:void(0);"  data-bs-toggle="modal" class="box-icon bg-danger quick-add">
                        <span class="icon icon-bag"></span>
                        <span class="tooltip"> @lang('home.out of stock')  </span>
                    </a>
                @endif
                <a href="javascript:void(0);" data-stock_id="{{$cartProduct->stock_id}}" class="box-icon bg_white wishlist btn-icon-action {{Helper::ifNotInWishlist($cartProduct->stock_id) ? 'add-to-wishlist' :'remove-from-wishlist active'}}">
                    <span class="icon icon-heart"></span>
                    <span class="tooltip">@lang('home.Add to Wishlist')</span>
                    <span class="icon icon-delete"></span>
                </a>
            </div>
        </div>
        <div class="card-product-info">
            <a href="{{LaravelLocalization::localizeUrl('product/'.$cartProduct->link)}}" class="title link fw-6">{{$cartProduct->name}}</a>
            <span class="price">
                @if ($cartProduct->discount)
                    <span class="old-price text_primary">{{$cartProduct->price}} @lang('home.EGP')</span>
                @endif
                <span class="new-price">{{$cartProduct->net_price}} @lang('home.EGP')</span>
            </span>
            <div class="pr-stock">
                <div class="pr-stock-status d-flex justify-content-between align-items-center">
                    <div class="pr-stock-available">
                        <span class="pr-stock-label fs-12 fw-6">@lang('home.available') </span>
                        <span class="pr-stock-value fs-12 fw-6">{{$cartProduct->available}} </span>
                    </div>
                    <div class="pr-stock-sold">
                        <span class="pr-stock-label fs-12 fw-6">@lang('home.Sold') </span>
                        <span class="pr-stock-value fs-12 fw-6">{{$cartProduct->sold}} </span>
                    </div>
                </div>
                @php
                    $stock = $cartProduct->available + $cartProduct->sold ;
                    $percentage = $cartProduct->available / $stock * 100 ;
                @endphp
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: {{$percentage}}%" aria-valuenow="{{  $percentage}}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="count-down">
                <div class="tf-countdown-v2">
                    <div class="js-countdown" data-timer="{{\Carbon\Carbon::now()->diffInSeconds(\Carbon\Carbon::parse($product->discount_end_date))}}" data-labels="Days,Hours,Mins,Secs"></div>
                </div>
            </div>
            
        </div>
    </div>
