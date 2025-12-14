<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
@yield('meta')

@include('layouts.partials.hreflang')
<!-- font -->
<link rel="stylesheet" href="{{Helper::frontFilesPath('fonts/fonts.css')}}">
<!-- Icons -->
<link rel="stylesheet" href="{{Helper::frontFilesPath('fonts/font-icons.css')}}">
<link rel="stylesheet" href="{{Helper::frontFilesPath('css/bootstrap.min.css')}}">
<link rel="stylesheet" href="{{Helper::frontFilesPath('css/image-compare-viewer.min.css')}}">
<link rel="stylesheet" href="{{Helper::frontFilesPath('css/swiper-bundle.min.css')}}">
<link rel="stylesheet" href="{{Helper::frontFilesPath('css/animate.css')}}">
<link rel="stylesheet"type="text/css" href="{{Helper::frontFilesPath('css/styles.css')}}"/>

<!-- Favicon and Touch Icons  -->
<link rel="shortcut icon" href="{{config('site_favicon')}}">
<link rel="apple-touch-icon-precomposed" href="{{config('site_favicon')}}">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="{{url('public/assets/back/css/toastr.css')}}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


@yield('style')