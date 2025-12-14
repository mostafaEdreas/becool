<!-- Footer -->
<footer id="footer" class="footer md-pb-70 position-relative">
    <div class="footer-wrap">
        <div class="footer-body">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="footer-infor">
                            <div class="footer-logo">
                                <a href="{{LaravelLocalization::localizeUrl('/')}}">
                                    <img src="{{config('site_logo')}}" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="footer-infor">
                            <div class="footer-heading footer-heading-desktop">
                                <h6>@lang('home.Contact details')</h6>
                            </div>
                            <div class="footer-heading footer-heading-moblie">
                                <h6> @lang('home.Contact details')</h6>
                            </div>
                            <ul>
                                @if(config('site_contact_email'))
                         
                                    <li>
                                        <p>@lang('home.email') <a href="mailto: {{config('site_contact_email')}}" target="_blank"> {{config('site_contact_email')}}</a></p>
                                    </li>
                                @elseif(config('site_email'))
                                    <li>
                                        <p>@lang('home.email')  <a href="mailto: {{config('site_email')}}" target="_blank"> {{config('site_email')}}</a></p>
                                    </li>
                                @endif
                                <li>
                                    <p>@lang('home.phone') <a href="tel:+2{{config('site_mobile')}}">{{config('site_mobile')}}</a></p>
                                </li>
                            </ul>
                            <a href="{{LaravelLocalization::localizeUrl('contact-us')}}" class="tf-btn btn-line">@lang('home.map')<i class="icon icon-arrow1-top-left"></i></a>
                           
                            <ul class="tf-social-icon d-flex gap-10">
                                @if (config('site_facebook'))
                                    <li><a href="{{config('site_facebook')}}" target="_blank" class="box-icon w_34 round social-facebook social-line"><i class="icon fs-14 icon-fb"></i></a></li>
                                @endif
                                @if (config('site_instagram'))
                                    <li><a href="{{config('site_instagram')}}" target="_blank" class="box-icon w_34 round social-instagram social-line"><i class="icon fs-14 icon-instagram"></i></a></li>
                                @endif
    
                                @if (config('site_twitter'))
                                    <li><a href="{{config('site_twitter')}}" target="_blank" class="box-icon w_34 round social-twiter social-line"><i class="icon fs-12 icon-Icon-x"></i></a></li>
                                @endif
    
                                @if (config('site_tiktok'))
                                    <li><a href="{{config('site_tiktok')}}" target="_blank" class="box-icon w_34 round social-tiktok social-line"><i class="icon fs-14 icon-tiktok"></i></a></li>
                                @endif
    
                                @if (config('site_pinterest'))
                                    <li><a href="{{config('site_pinterest')}}" target="_blank" class="box-icon w_34 round social-pinterest social-line"><i class="icon fs-14 icon-pinterest-1"></i></a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12 footer-col-block">
                        <div class="footer-heading footer-heading-desktop">
                            <h6>@lang('home.help')</h6>
                        </div>
                        <div class="footer-heading footer-heading-moblie">
                            <h6>@lang('home.help')</h6>
                        </div>
                        <ul class="footer-menu-list tf-collapse-content">
                            @foreach ($pages as $page )
                                <li>
                                    <a href="{{LaravelLocalization::localizeUrl('page/' .$page->link)}}" class="footer-menu_item">{{ $page->title}}</a>
                                </li>
                            @endforeach
                            
                        </ul>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12 footer-col-block">
                        <div class="footer-heading footer-heading-desktop">
                            <h6>@lang('home.about')</h6>
                        </div>
                        <div class="footer-heading footer-heading-moblie">
                            <h6>@lang('home.about')</h6>
                        </div>
                        <ul class="footer-menu-list tf-collapse-content">
                            <li>
                                <a href="{{LaravelLocalization::localizeUrl('about-us')}}" class="footer-menu_item">@lang('home.about-us')</a>
                            </li>
    
                            <li>
                                <a href="{{LaravelLocalization::localizeUrl('contact-us')}}" class="footer-menu_item">@lang('home.contact_us')</a>
                            </li>
                            @auth
                                <li>
                                    <a href="{{LaravelLocalization::localizeUrl('dashboard/my-account')}}" class="footer-menu_item">
                                        @lang('home.my_account')
                                    </a>
                                </li>
                            @endauth
                            @if (!auth()->check())
                                <li>
                                    <a href="{{LaravelLocalization::localizeUrl('login')}}" class="footer-menu_item">
                                        @lang('home.login')
                                    </a>
                                </li>
                            @endif
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @include('website.footer.copy-right')
    </div>
</footer>

 @include('website.modals')
