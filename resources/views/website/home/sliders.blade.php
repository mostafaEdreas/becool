@if (!empty($sliders1) || !empty($sliders2) || !empty($sliders3)  )
    <section class="">
        <div class="container">
            <div class="tf-slideshow slider-effect-fade slider-grocery position-relative flat-spacing-25 pb_0">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12 col-md-8">
                            <div dir="ltr" class="swiper tf-sw-slideshow mb-3 radius-20" data-preview="1" data-tablet="1" data-mobile="1" data-centered="false" data-space="0" data-loop="true" data-auto-play="true" data-delay="2000" data-speed="1000">
                                <div class="swiper-wrapper">
                                    @foreach ($sliders1 as $slider)
                                        <div class="swiper-slide" lazy="true">
                                            <div class="wrap-slider">
                                                <img class="lazyload" data-src="{{$slider->image_source}}" src="{{$slider->image_source}}" alt="hp-slideshow-01">
                                                
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="wrap-pagination">
                                    <div class="container">
                                        <div class="sw-dots sw-pagination-slider justify-content-xl-start justify-content-center"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-4">
                            <div dir="ltr" class="swiper mb-3 tf-sw-slideshow2 radius-20" data-preview="1" data-tablet="1" data-mobile="1" data-centered="false" data-space="0" data-loop="true" data-auto-play="true" data-delay="2500" data-speed="1500">
                                <div class="swiper-wrapper">
                                    @foreach ($sliders2 as $slider)
                                        <div class="swiper-slide" lazy="true">
                                            <div class="wrap-slider">
                                                <img class="lazyload" data-src="{{$slider->image_source}}" src="{{$slider->image_source}}" alt="hp-slideshow-01">
                                                
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="wrap-pagination">
                                    <div class="container">
                                        <div class="sw-dots sw-pagination-slider justify-content-xl-start justify-content-center"></div>
                                    </div>
                                </div>
                            </div>
                            <div dir="ltr" class="swiper tf-sw-slideshow3 radius-20" data-preview="1" data-tablet="1" data-mobile="1" data-centered="false" data-space="0" data-loop="true" data-auto-play="true" data-delay="3000" data-speed="2000">
                                <div class="swiper-wrapper">
                                    @foreach ($sliders3 as $slider)
                                        <div class="swiper-slide" lazy="true">
                                            <div class="wrap-slider">
                                                <img class="lazyload" data-src="{{$slider->image_source}}" src="{{$slider->image_source}}" alt="hp-slideshow-01">
                                                
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="wrap-pagination">
                                    <div class="container">
                                        <div class="sw-dots sw-pagination-slider justify-content-xl-start justify-content-center"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                            
                </div>  
            </div>
        </div>
    </section>
@endif
