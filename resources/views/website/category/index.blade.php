@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp
    @php echo $schema @endphp
@endsection
@section('content')

    @include('website.banner',['bannerTitle' =>  __('home.categories') ])

    <section class="flat-spacing-30 flat-control-sw main-category">
        <div class="container">
            <div class="flat-title flex-row justify-content-between px-0">
                <span class="title fw-6 wow fadeInUp" data-wow-delay="0s">@lang('home.categories')</span>
                <div class="box-sw-navigation">
                    <div class="sw-dots style-2 medium sw-pagination-recent justify-content-center"></div>
                </div>
            </div> 
                <div class="row justify-content-center">
                    @foreach($categories as $category)
                        <div class="col-sm-12 col-md-4">
                            <div class="collection-item-circle has-bg has-bg-2 hover-img">
                                <a href="{{LaravelLocalization::localizeUrl('category/'.$category->link)}}" class="collection-image img-style">
                                    <img class="lazyload" data-src="{{$category->image_source}}" alt="collection-img" src="{{$category->image_source}}">
                                </a>
                                <div class="collection-content text-center">
                                    <a href="{{LaravelLocalization::localizeUrl('category/'.$category->link)}}" class="link title fw-5"> {{ $category->name }}</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
@endsection
