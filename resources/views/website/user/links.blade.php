<div class="col-lg-3">
    <div class="wrap-sidebar-account">
        <ul class="my-account-nav">
            <li><a href="{{LaravelLocalization::localizeUrl('dashboard/my-account')}}" class="my-account-nav-item @if(Request::segment(2) == 'dashboard' && Request::segment(3) == 'my-account'  ) active @endif" >@lang('home.my_account')</a></li>
            <li><a href="{{LaravelLocalization::localizeUrl('dashboard/my-orders')}}" class="my-account-nav-item @if(Request::segment(2) == 'dashboard' && Request::segment(3) == 'my-orders'  ) active @endif">@lang('home.my_orders')</a></li>
            <li><a href="{{LaravelLocalization::localizeUrl('dashboard/my-addresses')}}" class="my-account-nav-item @if(Request::segment(2) == 'dashboard' && Request::segment(3) == 'my-addresses'  ) active @endif">@lang('home.addresses')</a></li>
            <li><a href="{{LaravelLocalization::localizeUrl('dashboard/edit-my-account')}}" class="my-account-nav-item @if(Request::segment(2) == 'dashboard' && Request::segment(3) == 'edit-my-account'  ) active @endif"> @lang('home.edit_account_information')</a></li>
            <li><a href="{{LaravelLocalization::localizeUrl('wishlists')}}" class="my-account-nav-item">@lang('home.wishlist')</a></li>
            {{-- <li><a href="login.html" class="my-account-nav-item">Logout</a></li> --}}
        </ul>
    </div>
</div>