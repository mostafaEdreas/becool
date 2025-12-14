<!-- Best seller -->
@if (!$bestSeller->isEmpty())
    <!-- Deals -->
        <section class="flat-spacing-8">
            <div class="container">
                <div class="flat-title flex-row justify-content-center px-0">
                    <span class="title fw-6 wow fadeInUp" data-wow-delay="0s">@lang('home.bestSeller')</span>
                </div>
                <div dir="ltr" class="swiper tf-sw-product-sell" data-preview="4" data-tablet="4" data-mobile="1" data-space-lg="30" data-space-md="15" data-pagination="1" data-pagination-md="3" data-pagination-lg="3">
                    <div class="swiper-wrapper">
                        @foreach ($bestSeller as $best )
                            <div class="swiper-slide" lazy="true">
                                @include('website.card-product' , ['cartProduct' => $best , 'cartProductId' => 'best-seller-'.$best->link ])
                            </div>
                        @endforeach                                
                    </div>
                    <div class="sw-dots style-2 sw-pagination-product justify-content-center"></div>
                </div>
            </div>
        </section>
    <!-- Deals -->
@endif
<!-- Banner Collection -->  