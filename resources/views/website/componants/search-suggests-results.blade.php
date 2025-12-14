@forelse ($products as $product )
    <li>
        <a class="search-result-item" href="{{LaravelLocalization::localizeUrl('product/'.$product->link)}}">
            <div class="img-box">
                <img src="{{$product->main_image_source}}" width="60" height="60" alt="">
            </div>
            <div class="box-content">
                <p class="title link">{{$product->name}}</p>
                <div class="d-flex gap-10">
                @if ($product->discount)     
                      <span class="old-price">{{$product->price}}  @lang('home.EGP')</span>
                @endif
                <span class="new-price">{{$product->net_price}}  @lang('home.EGP')</span>
                </div>
            </div>
        </a>
    </li>
@empty
    <li>
        <div class="search-result-item" >
            @lang('home.empty_result')
        </div>
    </li> 
@endforelse