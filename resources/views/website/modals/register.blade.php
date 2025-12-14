{{-- register start--}}
<div class="modal modalCentered fade form-sign-in modal-part-content" id="register">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="header">
                <div class="demo-title">@lang('home.register')</div>
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
            </div>
            <div class="tf-login-form">
                <form class="" action="{{ route('register') }}" method="post">
                    @csrf
                    <div class="tf-field style-1">
                        <input class="tf-field-input tf-input" placeholder="@lang('home.f_name')" type="text" @old('f_name')  name="f_name">
                        <label class="tf-field-label" for="">@lang('home.f_name')</label>
                    </div>
                    <div class="tf-field style-1">
                        <input class="tf-field-input tf-input" placeholder="@lang('home.l_name')" type="text" @old('l_name')   name="l_name">
                        <label class="tf-field-label" for="">@lang('home.l_name')</label>
                    </div>
                    <div class="tf-field style-1">
                        <input class="tf-field-input tf-input" placeholder=" " type="text" @old('phone')   name="phone">
                        <label class="tf-field-label" for="">@lang('home.phone') *</label>
                    </div>
                    <div class="tf-field style-1">
                        <input class="tf-field-input tf-input" placeholder=" " type="email" @old('email')   name="email">
                        <label class="tf-field-label" for="">@lang('home.email') *</label>
                    </div>
                    <div class="tf-field style-1">
                        <input class="tf-field-input tf-input" placeholder="@lang('home.password')"  type="password"  name="password">
                        <label class="tf-field-label" for="">@lang('home.password') *</label>
                    </div>
                    <div class="tf-field style-1">
                        <input class="tf-field-input tf-input" placeholder="@lang('home.confirm_password')" type="password"  name="password_confirmation">
                        <label class="tf-field-label" for="">@lang('home.confirm_password') *</label>
                    </div>
                    <div class="bottom">
                        <div class="w-100">
                            <button type="submit" class="tf-btn btn-fill animate-hover-btn radius-3 w-100 justify-content-center"><span>@lang('home.register')</span></button>
                        </div>
                        <div class="w-100">
                            <a href="#login" data-bs-toggle="modal" class="btn-link fw-6 w-100 link">
                                @lang('home.Already have an account?')? @lang('home.login')
                                <i class="icon icon-arrow1-top-left"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- register end --}}
