<div class="tf-breadcrumb">
    <div class="container">
        <div class="tf-breadcrumb-wrap d-flex justify-content-between flex-wrap align-items-center">
            <div class="tf-breadcrumb-list">
                <a href="{{ LaravelLocalization::localizeUrl('/') }}" class="text">@lang('home.home')</a>
                <i class="icon icon-arrow-right"></i>
                @if ($product->category)
                    <a href="{{ LaravelLocalization::localizeUrl('category/'.$product->category_link) }}" class="text">{{$product->category_name}}</a>
                    <i class="icon icon-arrow-right"></i>
                @endif
                <span class="text">{{$product->name}}</span>
            </div>
            <div class="tf-breadcrumb-prev-next">
                <a href="{{ LaravelLocalization::localizeUrl('products') }}" class="tf-breadcrumb-back hover-tooltip center">
                    <i class="icon icon-shop"></i>
                    <!-- <span class="tooltip">Back to Women</span> -->
                </a>
            </div>
        </div>
    </div>
</div>