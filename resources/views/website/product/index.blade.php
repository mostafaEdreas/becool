@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp
    @php echo $schema @endphp
@endsection
@section('content')
    <div class="page-content">
        @include('website.product.banner' ,['product' => $productInfo])
        @include('website.product.product-info',['product' => $productInfo])
        @include('website.product.tabs',['product' => $productInfo])
        @include('website.product.related',['product' => $productInfo])
    </div>
@endsection
@section('script')
@endsection
