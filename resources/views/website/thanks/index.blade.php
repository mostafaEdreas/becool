@extends('layouts.app')
@section('meta')
    <title> @lang('home.thank you your order placed successfully')</title>
@endsection
@section('content')

@include('website.banner', [
    'bannerTitle' =>__('home.order_completed'),
])
<section class="page-404-wrap">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="image"> <img src="{{url('public/assets/front/images/icon/thank-you.webp')}}" alt=""> </div>
                <div class="title"> @lang('home.for paying and purchasing from our site') </div>
                <p></p> <a href="{{LaravelLocalization::localizeUrl('products')}}"
                    class="tf-btn btn-sm radius-3 btn-fill btn-icon animate-hover-btn">@lang('home.Shop Now')</a>
            </div>
        </div>
    </div>
</section> <!-- /page-404 --> <!-- Footer -->
@endsection
