@extends('layouts.admin')

@section('meta')
<title>{{ trans('home.edit') }} {{ trans('home.home_images') }}</title>
@endsection

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ trans('home.home_images') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ trans('home.admin') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ url('admin/home-images') }}">{{ trans('home.home_images') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ trans('home.edit') }}</li>
            </ol>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Row -->
    <div class="row">
        <div class="col-sm-12 col-xl-12 col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    <div>
                        <h6 class="card-title mb-1">{{ trans('home.edit') }}</h6>
                    </div>

                    {!! Form::open(['method' => 'PATCH', 'url' => route('home-images.update', $homeImage->id), 'data-toggle' => 'validator', 'files' => true]) !!}
                        <div class="row">

                            <div class="form-group col-md-6">
                                <label>{{ trans('home.title_en') }}</label>
                                <input class="form-control" name="title_en" type="text" placeholder="{{ trans('home.title_en') }}" value="{{ $homeImage->title_en }}" >
                            </div>

                            <div class="form-group col-md-6">
                                <label>{{ trans('home.title_ar') }}</label>
                                <input class="form-control" name="title_ar" type="text" placeholder="{{ trans('home.title_ar') }}" value="{{ $homeImage->title_ar }}" >
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ trans('home.title_ar') }}</label>
                                <input type="text" class="form-control" name="link" value="{{ $homeImage->link }}" placeholder="{{ trans('home.link') }}">
                            </div>
                            <!-- Order -->
                            <div class="form-group col-md-6">
                                <label>{{ trans('home.order') }}</label>
                                <input type="number" class="form-control" name="order" value="{{ $homeImage->order }}" min="1" placeholder="{{ trans('home.order') }}">
                            </div>

                            <div class="col-md-6">
                                <label>{{ trans('home.image') }} (Recommended size: 1920x1080px, Max 1MB)</label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ trans('home.upload') }}</span>
                                    </div>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="image">
                                        <label class="custom-file-label">{{ trans('home.choose_image') }}</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3 text-center">
                                <img src="{{ $homeImage->image_200 }}" width="300" class="img-thumbnail">
                            </div>


                            <div class="form-group col-md-6">
                                <label class="">{{trans('home.desc_en')}}</label>
                                <textarea class="form-control area1" name="text_en" type="text" placeholder="{{trans('home.desc_en')}}" >{{$homeImage->text_en}}</textarea>
                            </div>

                            <div class="form-group col-md-6">
                                <label class="">{{trans('home.desc_ar')}}</label>
                                <textarea class="form-control area1" name="text_ar" type="text" placeholder="{{trans('home.desc_ar')}}">{{$homeImage->text_ar}}</textarea>
                            </div>

                            <div class="form-group col-md-12 mt-3">
                                <label class="ckbox">
                                    <input name="status" value="1" {{ $homeImage->status == 1 ? 'checked' : '' }} type="checkbox">
                                    <span class="tx-13">{{ trans('home.publish') }}</span>
                                </label>
                            </div>

                            <div class="form-group col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i> {{ trans('home.save') }}</button>
                                <a href="{{ url('/admin/home-images') }}"><button type="button" class="btn btn-danger mr-1"><i class="icon-trash"></i> {{ trans('home.cancel') }}</button></a>
                            </div>

                        </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
</div>
@endsection
