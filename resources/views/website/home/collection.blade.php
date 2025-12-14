@if (!$brandsHaveProduct->take(5)->isEmpty())


        <!-- Popular product -->
        <section class="flat-spacing-5 pt_0">
            <div class="container">
                <div class="flat-animate-tab">
                    <div class="flat-title flat-title-tab flex-row justify-content-between px-0">
                        <span class="title text-nowrap fw-6 wow fadeInUp" data-wow-delay="0s">@lang('home.products')</span>
                        <ul class="widget-tab-5" role="tablist">
                            @foreach ($brandsHaveProduct->take(5) as $brand )
                                <li class="nav-tab-item" role="presentation">   
                                    <a href="#{{$brand->link}}" class="{{$loop->first ? 'active' : ''}}" data-bs-toggle="tab">{{$brand->name}}</a>
                                </li>
                            @endforeach
                           
                            <li class="nav-tab-item">
                                <a href="{{LaravelLocalization::localizeUrl('brands/')}}" class="d-flex align-items-center gap-10">
                                    @lang('home.show') @lang('home.brands')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">  <path d="M1.07692 10L0 8.92308L7.38462 1.53846H0.769231V0H10V9.23077H8.46154V2.61538L1.07692 10Z" fill="currentColor"></path></svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        @foreach ($brandsHaveProduct as $brand )
                        <div class="tab-pane {{$loop->first ? 'active show' : ''}} " id="{{$brand->link}}" role="tabpanel">
                            {{--
                            <div class="tf-grid-layout tf-col-2 xl-col-4">
                                <!-- card product 1 -->
                                @foreach ( $brand->products as $product )
                                    @if($product->net_price)
                                        @include('website.card-product' , ['cartProduct' => $product  ])
                                    @endif
                                @endforeach
                            </div>
                             --}}  
                            <div dir="ltr" class="swiper tf-sw-product-sell" data-preview="4" data-tablet="4" data-mobile="1" data-space-lg="30" data-space-md="15" data-pagination="1" data-pagination-md="3" data-pagination-lg="3">
                                <div class="swiper-wrapper">
                                    @foreach ( $brand->products as $product )
                                        <div class="swiper-slide" lazy="true">
                                            @if($product->net_price)
                                                @include('website.card-product' , ['cartProduct' => $product  ])
                                            @endif
                                        </div>
                                    @endforeach                                
                                </div>
                                <div class="sw-dots style-2 sw-pagination-product justify-content-center"></div>
                            </div>
                                
                                
                                
                            
                        </div>
                        @endforeach
                    </div>
                </div>
                
            </div>
        </section>
        <!-- /Popular product -->
@endif
