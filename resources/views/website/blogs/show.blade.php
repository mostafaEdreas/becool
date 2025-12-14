@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp
    @php echo $schema @endphp
@endsection
@section('content')
    <div class="page-content">
        <!-- blog-detail -->
        @include('website.banner',['bannerTitle' =>  $blog->title ])

        <div class="blog-detail">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="blog-detail-main">
                            <div class="blog-detail-main-heading">                                
                                <div class="image">
                                    <img class="lazyload" data-src="{{ $blog->image_source}}" src="{{ $blog->image_source}}" alt="">
                                </div>
                            </div>
                            <blockquote>
                                <h5>
                                     {{ $blog->title}}
                                </h5>
                               
                            </blockquote>
                            <div class="">
                                   {!! $blog->text !!}
                            </div>
                         
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- /blog-detail -->
      
    </div>
@endsection
@section('script')
@endsection
