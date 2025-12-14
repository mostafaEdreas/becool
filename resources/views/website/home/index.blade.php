@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp
    @php echo $schema @endphp
@endsection
@section('content')
    @include('website.home.sliders')
    @include('website.home.brands')    
    @include('website.home.collection')
    @if (!$productsHaveDiscount->isEmpty())
        @include('website.home.offers', ['productdDiscount' => $productsHaveDiscount[1] ?? null])
    @endif
    @include('website.home.images')

    @include('website.home.best-seller')


@endsection
@section('script')
@endsection