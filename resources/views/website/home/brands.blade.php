

<!-- Categories -->
<section class="flat-spacing-30 flat-control-sw pt-2">
    <div class="container">
        <div class="flat-title flex-row justify-content-between px-0 mb-2">
            <span class="title fw-6 wow fadeInUp" data-wow-delay="0s">@lang('home.brands')</span>
            <div class="box-sw-navigation">
                <div class="sw-dots style-2 medium sw-pagination-recent justify-content-center"></div>
            </div>
        </div> 
        <div dir="ltr" class="swiper tf-sw-recent wow fadeInUp" data-preview="6" data-tablet="3" data-mobile="2" data-space-lg="30" data-space-md="30" data-space="15" data-pagination="2" data-pagination-md="3" data-pagination-lg="3">
            <div class="swiper-wrapper">
                @foreach($brands as $brand)
                <div class="swiper-slide">
                    <div class="collection-item-circle has-bg has-bg-2 hover-img">
                        <a href="{{LaravelLocalization::localizeUrl('brand/'.$brand->link)}}" class="collection-image img-style">
                            <img class="lazyload" data-src="{{$brand->image_source}}" alt="collection-img" src="{{$brand->image_source}}">
                        </a>
                        <div class="collection-content text-center">
                            <a href="{{LaravelLocalization::localizeUrl('brand/'.$brand->link)}}" class="link title fw-5"> {{ $brand->name }}</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- /Categories -->