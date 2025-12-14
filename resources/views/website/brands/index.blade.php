@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp
    @php echo $schema @endphp
@endsection
@section('content')
    <div class="page-content">
        <!-- blog-detail -->
        @include('website.banner',['bannerTitle' =>  __('home.brands') ])

          @include('website.home.brands')
    
        <!-- /blog-detail -->
      
    </div>
@endsection
@section('script')
@endsection
