
<!-- toolbar-bottom -->
<div class="tf-toolbar-bottom type-1150">
    <div class="toolbar-item">
        <a href="#canvasSearch" data-bs-toggle="offcanvas" aria-controls="offcanvasLeft">
            <div class="toolbar-icon">
                <i class="icon-search"></i>
            </div>
            <div class="toolbar-label">@lang('home.search')</div>
        </a>
    </div>
    <div class="toolbar-item">
        <a href="{{ auth()->check() ? LaravelLocalization::localizeUrl('dashboard/my-account'): '#login'}}" data-bs-toggle="modal">
            <div class="toolbar-icon">
                <i class="icon-account"></i>
            </div>
            <div class="toolbar-label">@lang('home.account')</div>
        </a>
    </div>
    @auth
        <div class="toolbar-item">
            <a href="{{LaravelLocalization::localizeUrl('dashboard/my-account')}}">
                <div class="toolbar-icon">
                    <i class="icon-heart"></i>
                    <div class="toolbar-count count-box-wishlist">{{$wishlist->count()}}</div>
                </div>
                <div class="toolbar-label">@lang('home.wishlist')</div>
            </a>
        </div>
    @endauth
    
    <div class="toolbar-item">
        <a href="#shoppingCart" data-bs-toggle="modal">
            <div class="toolbar-icon">
                <i class="icon-bag"></i>
                <div class="toolbar-count count-box-cart"> {{ $cart->items()->count()}} </div>
            </div>
            <div class="toolbar-label"> @lang('home.cart') </div>
        </a>
    </div>
</div>
<!-- /toolbar-bottom -->
<!-- /modal quick_add -->