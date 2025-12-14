@if(Request::segment(2) == 'product')
    <link rel="alternate" hreflang="en-eg" href="{{ LaravelLocalization::getLocalizedURL('en', 'product/'. (isset($product) ? $product?->link_ar : 'no-product'), [], true) }}" />
@elseif(Request::segment(2) == 'category')
    <link rel="alternate" hreflang="en-eg" href="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}"/>
@elseif(Request::segment(2) == 'brand')
    <link rel="alternate" hreflang="en-eg" href="{{ LaravelLocalization::getLocalizedURL('en', null , [], true) }}"/>
@elseif(Request::segment(2) == 'page')
    <link rel="alternate" hreflang="en-eg" href="{{ LaravelLocalization::getLocalizedURL('en', 'page/'.(isset($page) ? $page?->link_ar : 'no-product'), [], true) }}"/>
@elseif(Request::segment(2) == 'trending')
    <link rel="alternate" hreflang="en-eg" href="{{ LaravelLocalization::getLocalizedURL('en', 'trending/'.isset($blog) ? $blog?->link_ar : 'no-product', [], true) }}" />
@else
    <link rel="alternate" hreflang="en-eg" href="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}"/>
@endif

@if(Request::segment(2) == 'product')
   <link rel="alternate" hreflang="ar-eg" href="{{ LaravelLocalization::getLocalizedURL('ar', 'product/'. (isset($product) ? $product?->link_ar : 'no-product'), [], true) }}" />
@elseif(Request::segment(2) == 'category')
    <link rel="alternate" hreflang="ar-eg" href="{{ LaravelLocalization::getLocalizedURL('ar', null, [], true) }}" />
@elseif(Request::segment(2) == 'brand')
    <link rel="alternate" hreflang="ar-eg" href="{{ LaravelLocalization::getLocalizedURL('ar', null, [], true) }}" />
@elseif(Request::segment(2) == 'page')
    <link rel="alternate" hreflang="ar-eg" href="{{ LaravelLocalization::getLocalizedURL('ar', 'page/'.(isset($page) ? $page?->link_ar : 'no-product'), [], true) }}" />
@elseif(Request::segment(2) == 'trending')
    <link rel="alternate" hreflang="ar-eg" href="{{ LaravelLocalization::getLocalizedURL('ar', 'trending/'.isset($blog) ? $blog?->link_ar : 'no-product', [], true) }}" />
@else
    <link rel="alternate" hreflang="ar-eg" href="{{ LaravelLocalization::getLocalizedURL('ar', null, [], true) }}" />
@endif

@if(Request::segment(2) == 'product')
   <link rel="alternate" hreflang="x-default" href="{{ LaravelLocalization::getLocalizedURL('ar', 'product/'. (isset($product) ? $product?->link_ar : 'no-product'), [], true) }}" />
@elseif(Request::segment(2) == 'category')
    <link rel="alternate" hreflang="x-default" href="{{ LaravelLocalization::getLocalizedURL('ar', null , [], true) }}" />
@elseif(Request::segment(2) == 'brand')
    <link rel="alternate" hreflang="x-default" href="{{ LaravelLocalization::getLocalizedURL('ar', null , [], true) }}" />
@elseif(Request::segment(2) == 'page')
    <link rel="alternate" hreflang="x-default" href="{{ LaravelLocalization::getLocalizedURL('ar', 'page/'.(isset($page) ? $page?->link_ar : 'no-product'), [], true) }}" />
@elseif(Request::segment(2) == 'trending')
    <link rel="alternate" hreflang="x-default" href="{{ LaravelLocalization::getLocalizedURL('ar', 'trending/'. (isset($blog) ? $blog?->link_ar : 'no-product'), [], true) }}" />
@else
    <link rel="alternate" hreflang="x-default" href="{{ LaravelLocalization::getLocalizedURL('ar', null, [], true) }}" />
@endif