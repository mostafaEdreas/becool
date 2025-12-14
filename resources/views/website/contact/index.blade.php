@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp

    @php echo $schema @endphp
@endsection
@section('content')


@include('website.banner',['bannerTitle' => __('home.contact_us') ])


<!-- form -->
<section class="flat-spacing-21">
    <div class="container">
        <div class="tf-grid-layout gap30 lg-col-2">
            
            <div class="tf-content-left">
                <h5 class="mb_20">  @lang('home.contact_us')</h5>
                <div class="mb_20">
                    <h5 class="mb_15"><strong> <img src="{{url('public/assets/front/images/icon/map.png')}}" alt="Profile" width="22"> @lang('home.address')</strong></h5>
                    <p>{{config('site_address1')}}</p>
                    <p>{{config('site_address2')}}</p>
                </div>
                <div class="mb_20">
                    <h5 class="mb_15"><strong> <img src="{{url('public/assets/front/images/icon/iphone.png')}}" alt="Profile" width="22"> @lang('home.phone')</strong></h5>
                    <p><a href="tel:+2{{config('site_mobile')}}">{{config('site_mobile')}}</a></p>
                </div>
                @if(config('site_contact_email'))
                    <div class="mb_20">
                        <h5 class="mb_15"><strong> <img src="{{url('public/assets/front/images/icon/mail.png')}}" alt="Profile" width="22"> @lang('home.email')</strong></h5>
                        <p><a href="mailto:{{config('site_email')}}">{{config('site_contact_email')}}</a></p>
                    </div>
                @elseif(config('site_email'))
                    <div class="mb_20">
                        <h5 class="mb_15"><strong> <img src="{{url('public/assets/front/images/icon/mail.png')}}" alt="Profile" width="22"> @lang('home.email')</strong></h5>
                        <p><a href="mailto:{{config('site_email')}}">{{config('site_email')}}</a></p>
                    </div>
                @endif
                {{-- <div class="mb_36">
                    <p class="mb_15"><strong>Open Time</strong></p>
                    <p class="mb_15">Our store has re-opened for shopping, </p>
                    <p>exchange Every day 11am to 7pm</p>
                </div> --}}
                <div>
                    <ul class="tf-social-icon d-flex gap-20 style-default">
                        @if (config('site_facebook'))
                            <li><a href="{{config('site_facebook')}}" target="_blank" class="box-icon link round social-facebook border-line-black"><i class="icon fs-14 icon-fb"></i></a></li>
                        @endif
                        @if (config('site_twitter'))
                            <li><a href="{{config('site_twitter')}}" target="_blank" class="box-icon link round social-twiter border-line-black"><i class="fab fa-twitter fs-12"></i></a></li>
                        @endif
                        @if (config('site_instagram'))
                            <li><a href="{{config('site_instagram')}}" target="_blank" class="box-icon link round social-instagram border-line-black"><i class="icon fs-14 icon-instagram"></i></a></li>
                        @endif

                        @if (config('site_tiktok'))
                            <li><a href="{{config('site_tiktok')}}" target="_blank" class="box-icon link round social-tiktok border-line-black"><i class="icon fs-14 icon-tiktok"></i></a></li>
                        @endif

                        @if (config('site_pinterest'))
                            <li><a href="{{config('site_pinterest')}}" target="_blank" class="box-icon link round social-pinterest border-line-black"><i class="icon fs-14 icon-pinterest-1"></i></a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="tf-content-right">
                <h5 class="mb_20">@lang('home.get_in_touch')</h5>
                 <!--<p class="mb_24">If you’ve got great products your making or looking to work with us then drop us a line.</p> -->
                <div>
                    <form class="form-contact" id="contactSubmit" action="{{LaravelLocalization::localizeUrl('save/contact-us')}}" method="post">
                        <div class="d-flex gap-15 mb_15">
                            <fieldset class="w-100">
                                <input type="text" name="name" id="name"  placeholder="@lang('home.name') *"/>
                            </fieldset>
                            <fieldset class="w-100">
                                <input type="text" name="phone" id="phone"  placeholder="@lang('home.phone') *"/>
                            </fieldset>
                        </div>
                        <div class="d-flex gap-15 mb_15">
                            <fieldset class="w-100">
                                <input type="email" name="email" id="email"  placeholder="@lang('home.email') *"/>
                            </fieldset>
                            
                        </div>
                        <div class="mb_15">
                            <textarea placeholder="Message" name="message" id="message" required cols="30" rows="10"></textarea>
                        </div>
                        <div class="send-wrap">
                            <button type="submit" class="tf-btn w-100 radius-3 btn-fill animate-hover-btn justify-content-center">@lang('home.send')</button>
                        </div>
                    </form>
                </div>
            </div> 
        </div>
    </div>
    
</section>
<div class="w-100">
        <iframe src="{{config('site_map_url')}}" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
{{--
        <section class="bg_grey-7 flat-spacing-9">
            <div class="container">
                <div class="flat-title">
                    <span class="title">@lang('home.contactUs')</span>
                     <p class="sub-title text_black-2">If you’ve got great products your making or looking to work with us then drop us a line.</p>
                </div>
                <div>
                    <form  class="mw-705 mx-auto text-center form-contact" id="contactSubmit" action="LaravelLocalization::localizeUrl('save/contact-us')" method="post">
                        <div class="d-flex gap-15 mb_15">
                            <fieldset class="w-100">
                                <input type="text" name="name" id="name"  placeholder="@lang('home.name') *"/>
                            </fieldset>
                            <fieldset class="w-100">
                                <input type="text" name="phone" id="phone"  placeholder="@lang('home.phone') *"/>
                            </fieldset>
                        </div>
                        <div class="d-flex gap-15 mb_15">
                            <fieldset class="w-100">
                                <input type="email" name="email" id="email"  placeholder="@lang('home.email') *"/>
                            </fieldset>
                        </div>
                        <div class="mb_15">
                            <textarea placeholder="Message" name="message" id="message"  cols="30" rows="10"></textarea>
                        </div>
                        @csrf
                        <div class="send-wrap">
                            <button type="submit" class="tf-btn radius-3 btn-fill animate-hover-btn justify-content-center">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
 --}}
<!-- /form -->
@endsection

@section('script')
@include('website.scripts.show-message', [
  'formName' => '#contactSubmit',
  'urlForm' =>LaravelLocalization::localizeUrl('save/contact-us'),
])

@endsection
