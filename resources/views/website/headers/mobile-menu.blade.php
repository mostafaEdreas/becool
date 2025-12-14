<span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></span>
<div class="mb-canvas-content">
    <div class="mb-body">
        <ul class="nav-ul-mb" id="wrapper-menu-navigation">
            @foreach ($menus->take(2) as $menu) 
                @if ($menu->segment == 'home' ||  $menu->segment == '/')
                    <li class="nav-mb-item">
                        <a href="{{LaravelLocalization::localizeUrl('/')}}" class="mb-menu-link current">
                            <span> {{ $menu->name }}</span>
                        </a>
                    </li>
                @else
                    <li class="nav-mb-item">
                        <a href="{{LaravelLocalization::localizeUrl( $menu->segment)}}" class="mb-menu-link current">
                            <span>{{ $menu->name }}</span>
                        </a>
                    </li>
                @endif
            @endforeach

            <li class="nav-mb-item">
                <a href="#dropdown-menu-one" class="collapsed mb-menu-link current" data-bs-toggle="collapse" aria-expanded="true" aria-controls="dropdown-menu-one"> 
                    <span>@lang('home.categories')</span> 
                    <span class="btn-open-sub"></span>
                </a>
                <div id="dropdown-menu-one" class="collapse">
                    <ul class="sub-nav-menu" >
                        @foreach ($categories->take(5) as  $category)
                            <li>
                                <a href="{{LaravelLocalization::localizeUrl( 'category/'.$category->link )}}" class="sub-nav-link">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </li>
            <li class="nav-mb-item">
                <a href="#dropdown-menu-two" class="collapsed mb-menu-link current" data-bs-toggle="collapse" aria-expanded="true" aria-controls="dropdown-menu-two"> 
                    <span>@lang('home.barnds')</span> 
                    <span class="btn-open-sub"></span>
                </a>
                <div id="dropdown-menu-two" class="collapse">
                    <ul class="sub-nav-menu" id="sub-menu-navigation" >
                        @foreach ($brands->take(5) as  $brand)
                            <li>
                                <a href="{{LaravelLocalization::localizeUrl( 'brand/'.$brand->link )}}" class="sub-nav-link">
                                    <span>{{ $brand->name }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </li>
            @foreach ($menus->slice(2) as $menu) 
                <li class="nav-mb-item">
                    <a href="{{LaravelLocalization::localizeUrl($menu->segment)}}" class="mb-menu-link current">
                        <span> {{ $menu->name }}</span>
                    </a>
                </li>
            @endforeach
            

        
        </ul>
        <div class="mb-other-content">
            @auth
                <div class="d-flex group-icon">
                    <a href="{{LaravelLocalization::localizeUrl('wishlists')}}" class="site-nav-icon"><i class="icon icon-heart"></i>@lang('home.wish_list')</a>
                </div>
            @endauth
           
            <div class="mb-notice">
                <a href="{{LaravelLocalization::localizeUrl('contact-us')}}" class="text-need">@lang('home.help')</a>
            </div>
            <ul class="mb-info">
                <li>@lang('home.address'): {{config('site_address1')}}</li>
                <li>@lang('home.email') <b><a href="mailto:{{config('site_email')}}">{{config('site_email')}}</a></b></li>
                <li>@lang('home.phone') <b><a href="tel:+2{{config('site_mobile')}}">{{config('site_mobile')}}</a></b></li>
            </ul>
        </div>
    </div>
    <div class="mb-bottom">
        @if (!auth()->check())
            <a href="{{LaravelLocalization::localizeUrl('login')}}" class="site-nav-icon"><i class="icon icon-account"></i>@lang('home.login')</a>
        @endif
        <div class="tf-languages">
            <a href="{{LaravelLocalization::getLocalizedURL($lang === 'en' ? 'ar' : 'en') }}" class="lang">
                {{LaravelLocalization::getSupportedLocales()[$lang === 'en' ? 'ar' : 'en'  ?? 'en']['native']  }}
            </a>
        </div>
    </div>
</div>   