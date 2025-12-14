@extends('layouts.admin')

@section('meta')
<title>{{ trans('home.add') }} {{ trans('home.home_images') }}</title>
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
                <li class="breadcrumb-item active" aria-current="page">{{ trans('home.add') }}</li>
            </ol>
        </div>
    </div>
    <!-- End Page Header -->

    <div class="row">
        <div class="col-sm-12 col-xl-12 col-lg-12">
            <div class="card custom-card overflow-hidden">

                <div class="card-body">
                    <div>
                        <h6 class="card-title mb-1">{{ trans('home.add') }}</h6>
                    </div>

                    {!! Form::open(['route' => 'home-images.store', 'data-toggle' => 'validator', 'files' => true]) !!}
                    <div class="row">

                        <!-- Title EN -->
                        <div class="form-group col-md-6">
                            <label>{{ trans('home.title_en') }}</label>
                            <input type="text" class="form-control" name="title_en" value="{{ old('title_en') }}" placeholder="{{ trans('home.title_en') }}">
                        </div>

                        <!-- Title AR -->
                        <div class="form-group col-md-6">
                            <label>{{ trans('home.title_ar') }}</label>
                            <input type="text" class="form-control" name="title_ar" value="{{ old('title_ar') }}" placeholder="{{ trans('home.title_ar') }}">
                        </div>
                        <div class="form-group col-md-12">
                            <label>{{ trans('home.title_ar') }}</label>
                            <input type="text" class="form-control" name="link" value="{{ old('link') }}" placeholder="{{ trans('home.link') }}">
                        </div>
                        <!-- Order -->
                        <div class="form-group col-md-4">
                            <label>{{ trans('home.order') }}</label>
                            <input type="number" class="form-control" name="order" value="{{ old('order') }}" min="1" placeholder="{{ trans('home.order') }}">
                        </div>

                        <!-- Image Upload -->
                        <div class="form-group col-md-8">
                            <label>{{ trans('home.image') }} (jpeg, png, jpg, gif, svg, webp | max 1MB)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">{{ trans('home.upload') }}</span>
                                </div>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="image" required>
                                    <label class="custom-file-label">{{ trans('home.choose_image') }}</label>
                                </div>
                            </div>
                        </div>

                        <!-- Text EN -->
                        <div class="form-group col-md-6">
                            <label>{{ trans('home.text_en') }}</label>
                            <textarea  class="form-control" name="text_en"  placeholder="{{ trans('home.text_en') }}"> {{ old('text_en') }} </textarea>
                        </div>

                        <!-- Text AR -->
                        <div class="form-group col-md-6">
                            <label>{{ trans('home.text_ar') }}</label>
                            <textarea  class="form-control" name="text_ar"  placeholder="{{ trans('home.text_ar') }}"> {{ old('text_ar') }} </textarea>                        </div>


                        <!-- Status Checkbox -->
                        <div class="form-group col-md-4">
                            <label class="ckbox">
                                <input type="checkbox" name="status" value="1" {{ old('status', 1) ? 'checked' : '' }}>
                                <span class="tx-13">{{ trans('home.publish') }}</span>
                            </label>
                        </div>

                        <!-- Buttons -->
                        <div class="form-group col-md-12">
                            <button type="submit" class="btn btn-success">
                                <i class="icon-note"></i> {{ trans('home.save') }}
                            </button>
                            <a href="{{ url('/admin/home-images') }}" class="btn btn-danger mr-1">
                                <i class="icon-trash"></i> {{ trans('home.cancel') }}
                            </a>
                        </div>

                    </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
