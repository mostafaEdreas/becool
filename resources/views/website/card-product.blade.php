

    <div class="card-product style-9">
        <div class="card-product-wrapper">
            <a href="{{LaravelLocalization::localizeUrl('product/'.$cartProduct->link)}}" class="product-img">
                <img class="lazyload img-product" data-src="{{$cartProduct->main_image_source}}" src="{{$cartProduct->main_image_source}}" alt="image-product">
                <img class="lazyload img-hover" data-src="{{$cartProduct->second_image_source}}" src="{{$cartProduct->second_image_source}}" alt="image-product">
            </a>
            <div class="list-product-btn absolute-2">
                @auth()
                <a href="javascript:void(0);" data-stock_id="{{$cartProduct->stock_id}}" class="box-icon bg_white wishlist btn-icon-action {{Helper::ifNotInWishlist($cartProduct->stock_id) ? 'add-to-wishlist' :'remove-from-wishlist active'}}">
                    <span class="icon icon-heart"></span>
                    <span class="tooltip">@lang('home.Add to Wishlist')</span>
                    <span class="icon icon-delete"></span>
                </a>
                @endauth
                {{-- <a href="#compare" data-bs-toggle="offcanvas" aria-controls="offcanvasLeft" class="box-icon bg_white compare btn-icon-action">
                    <span class="icon icon-compare"></span>
                    <span class="tooltip">Add to Compare</span>
                    <span class="icon icon-check"></span>
                </a> 
           
                <a href="#quick_view" data-bs-toggle="modal" class="box-icon bg_white quickview tf-btn-loading">
                    <span class="icon icon-view"></span>
                    <span class="tooltip">Quick View</span>
                </a> --}}
            </div>
        </div>
        <div class="card-product-info">
            <div class="inner-info">
                <a href="{{LaravelLocalization::localizeUrl('product/'.$cartProduct->link)}}" class="title link fw-6">{{$cartProduct->name}}</a>
                <span class="price">
                    <span class="new-price">{{$cartProduct->net_price}}  @lang('home.EGP') </span>
                    @if($cartProduct->discount)
                    <span class="old-price text_primary">{{$cartProduct->price}}  @lang('home.EGP') </span>
                    @endif
                </span>
            </div>
            <div class="list-product-btn">
                @if($cartProduct->available > 0)
                    <a href="javascript:void(0);" data-stock_id="{{$cartProduct->stock_id}}" data-bs-toggle="modal" class="box-icon  quick-add tf-btn-loading anc-add-to-cart">
                        <span class="icon icon-bag"></span>
                        <span class="tooltip"> @lang('home.Add to Cart') </span>
                    </a>
                    @else
                    <a href="javascript:void(0);"  data-bs-toggle="modal" class="box-icon bg-danger quick-add  ">

                        <span class="icon icon-bag"></span>
                        <span class="tooltip"> @lang('home.out of stock')  </span>
                    </a>
                @endif
            </div>
            
        </div>
    </div>
