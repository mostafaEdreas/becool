@extends('layouts.app')
@section('meta')
    <title> @lang('home.my_account')</title>
@endsection
@section('content')

@include('website.banner', [
    'bannerTitle' =>__('home.my_account'),
])
        <!-- page-cart -->
        <section class="flat-spacing-11">
            <div class="container">
                <div class="row">
                    @include('website.user.links')

                    <div class="col-lg-9">
                        <div class="my-account-content account-edit">
                            <div class="">
                                <form class="" id="form-password-change" action="#">
                                    <div class="tf-field style-1 mb_15">
                                        <input class="tf-field-input tf-input" type="text" value="{{ $user->f_name }}"  disabled id="property1" >
                                        <label class="tf-field-label fw-4 text_black-2" for="property1">@lang('home.f_name')</label>
                                    </div>
                                    <div class="tf-field style-1 mb_15">
                                        <input class="tf-field-input tf-input" type="text" disabled value="{{ $user->l_name }}"  disabled id="property2" >
                                        <label class="tf-field-label fw-4 text_black-2" for="property2">@lang('home.l_name')</label>
                                    </div>
                                    <div class="tf-field style-1 mb_15">
                                        <input class="tf-field-input tf-input" type="text" disabled value="{{ $user->email }}"  id="property3" >
                                        <label class="tf-field-label fw-4 text_black-2" for="property3">@lang('home.email')</label>
                                    </div>
                                    <div class="tf-field style-1 mb_15">
                                        <input class="tf-field-input tf-input" type="text" disabled value="{{ $user->primary_address?->phone }}"  id="property3" >
                                        <label class="tf-field-label fw-4 text_black-2" for="property3">@lang('home.phone')</label>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- page-cart -->
@endsection
