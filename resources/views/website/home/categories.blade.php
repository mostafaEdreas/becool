@if (!$categoriesHaveProduct->take(10)->isEmpty())
 <!-- Banner Collection -->
<section class="flat-spacing-13 pt_0">
    <div class="container">
        <div dir="ltr" class="swiper tf-sw-collection" data-preview="2" data-tablet="2" data-mobile="1.2" data-space-lg="30" data-space-md="30" data-space="15" data-loop="false" data-auto-play="false">
            <div class="swiper-wrapper">
                @foreach ($categoriesHaveProduct->take(10) as $category )
                    <div class="swiper-slide">
                        <div class="collection-item-v4 hover-img">
                            <a href="{{LaravelLocalization::localizeUrl('category/'.$category->link)}}" class="collection-inner">
                                <div class="collection-image radius-10 img-style">
                                    <img class="lazyload" data-src="{{$category->image_source}}" src="{{$category->image_source}}" alt="collection-img">
                                </div>
                                <div class="collection-content text-start">
                                    <div class="bottom wow fadeInUp" data-wow-delay="0s">
                                        <button class="tf-btn style-3 btn-color-5 radius-60 animate-hover-btn">@lang('home.show') {{$category->name}}</button>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
                
            </div>
        </div>
    </div>
</section>
<!-- /Banner Collection -->
@endif