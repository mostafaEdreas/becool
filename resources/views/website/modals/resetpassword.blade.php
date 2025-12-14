       {{-- reset passwiord start --}}
        <div class="modal modalCentered fade form-sign-in modal-part-content" id="forgotPassword">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="header">
                        <div class="demo-title">@lang('home.Reset Password')</div>
                        <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                    </div>
                    <div class="tf-login-form">
                        <form action="{{ route('password.email') }}" method="post"class="">
                            {{-- <div>
                                <p></p>
                            </div> --}}
                            @csrf
                            <div class="tf-field style-1">
                                <input class="tf-field-input tf-input" placeholder="@lang('home.email') " type="email" @old('email')  name="email">
                                <label class="tf-field-label" for="">@lang('home.email') *</label>
                            </div>
                            <div>
                                <a href="#login" data-bs-toggle="modal" class="btn-link link">@lang('home.cancel')</a>
                            </div>
                            <div class="bottom">
                                <div class="w-100">
                                    <button type="submit" class="tf-btn btn-fill animate-hover-btn radius-3 w-100 justify-content-center"><span>@lang('home.Reset Password')</span></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- reset passwiord end --}}