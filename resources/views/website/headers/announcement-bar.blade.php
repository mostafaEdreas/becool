     <!-- Top bar -->
     <div class="tf-top-bar">
        <div class="px_15 lg-px_40">
            <div class="tf-top-bar_wrap grid-3 gap-30 align-items-center">
                <div class="tf-top-bar_left">
                    <ul class="d-flex gap-20">
                        <li>
                            <a href="{{LaravelLocalization::localizeUrl('contact-us')}}" class="fw-5">@lang('home.contact-us')</a>
                        </li>
                        <li>
                            <a href="{{LaravelLocalization::localizeUrl('categories')}}" class="fw-5">@lang('home.categories')</a>
                        </li>
                        <li>
                            <a href="{{LaravelLocalization::localizeUrl('barnds')}}" class="fw-5">@lang('home.brands')</a>
                        </li>
                    </ul>
                </div>
                <div class="text-center overflow-hidden">
                    <div dir="ltr" class="swiper tf-sw-top_bar" data-preview="1" data-space="0" data-loop="true" data-speed="1000" data-delay="2000">
                        <div class="swiper-wrapper">
                            @foreach ($announcements as $announcement )
                                <div class="swiper-slide">
                                    <p class="top-bar-text fw-5">{{ $announcement->title }}</p>
                                </div>
                            @endforeach
                           
                        </div>
                    </div>
                </div>

                <div class="top-bar-language tf-cur justify-content-end">
                    <div class="d-inline-block">
                        @lang('home.Need Assistance? Customer service at.')
                        <span class="fw-7">
                            @lang('home.call_us'): <a href="tel:+2{{config('site_mobile')}}" style="text-decoration: underline;" aria-describedby="external-message">{{config('site_mobile')}}</a>
                        </span>
                    </div>
                    
                    <div class="tf-languages">
                        <a href="{{LaravelLocalization::getLocalizedURL($lang === 'en' ? 'ar' : 'en') }}" class="lang">
                            {{LaravelLocalization::getSupportedLocales()[$lang === 'en' ? 'ar' : 'en'  ?? 'en']['native']  }}
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- /Top bar -->
