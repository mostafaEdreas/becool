@forelse ($products as $product )
    <div class="tf-loop-item">
        <div class="image">
            <a href="{{LaravelLocalization::localizeUrl('product/'.$product->link)}}">
                <img src="{{$product->main_image_source}}" alt="">
            </a>
        </div>
        <div class="content">
            <a href="{{LaravelLocalization::localizeUrl('product/'.$product->link)}}">{{$product->name}}</a>
            <div class="tf-product-info-price">
                @if ($product->discount)     
                    <div class="compare-at-price">{{$product->price}}  @lang('home.EGP')</div>
                @endif
                <div class="price-on-sale fw-6">{{$product->net_price}}  @lang('home.EGP')</div>
            </div>
        </div>
    </div>
@empty
    <div class="tf-loop-item">
            @lang('home.empty_result')
    </div> 
@endforelse
