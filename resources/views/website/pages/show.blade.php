@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp

    @php echo $schema @endphp
@endsection
@section('content')


@include('website.banner',['bannerTitle' => $page->title ])
<section class="flat-spacing-25">
    <div class="container">
        <div class="tf-main-area-page">
            <h4>{{ $page->title }}</h4>
            {!! $page->text !!}              
        </div>
    </div>
</section>
@endsection