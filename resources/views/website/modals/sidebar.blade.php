
<!-- shoppingCart -->
<div class="modal fullRight fade modal-shopping-cart" id="shoppingCart">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="header">
                <div class="title fw-5">@lang('home.shopping_cart')</div>
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
            </div>
            <div class="wrap">
                @if (config('site_shipping_free_in_status'))
                <div class="tf-mini-cart-threshold">
                    <div class="tf-progress-bar">
                        @php
                            $percantage = ( $cart->total_price / config('site_shipping_free_in_amount') ) * 100 ;
                        @endphp
                        <span id="progress" style="width: {{$percantage > 100 ? 100 : $percantage  }}%" class="progress-class">
                            <div class="progress-car">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="14" viewBox="0 0 21 14" fill="currentColor">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 0.875C0 0.391751 0.391751 0 0.875 0H13.5625C14.0457 0 14.4375 0.391751 14.4375 0.875V3.0625H17.3125C17.5867 3.0625 17.845 3.19101 18.0104 3.40969L20.8229 7.12844C20.9378 7.2804 21 7.46572 21 7.65625V11.375C21 11.8582 20.6082 12.25 20.125 12.25H17.7881C17.4278 13.2695 16.4554 14 15.3125 14C14.1696 14 13.1972 13.2695 12.8369 12.25H7.72563C7.36527 13.2695 6.39293 14 5.25 14C4.10706 14 3.13473 13.2695 2.77437 12.25H0.875C0.391751 12.25 0 11.8582 0 11.375V0.875ZM2.77437 10.5C3.13473 9.48047 4.10706 8.75 5.25 8.75C6.39293 8.75 7.36527 9.48046 7.72563 10.5H12.6875V1.75H1.75V10.5H2.77437ZM14.4375 8.89937V4.8125H16.8772L19.25 7.94987V10.5H17.7881C17.4278 9.48046 16.4554 8.75 15.3125 8.75C15.0057 8.75 14.7112 8.80264 14.4375 8.89937ZM5.25 10.5C4.76676 10.5 4.375 10.8918 4.375 11.375C4.375 11.8582 4.76676 12.25 5.25 12.25C5.73323 12.25 6.125 11.8582 6.125 11.375C6.125 10.8918 5.73323 10.5 5.25 10.5ZM15.3125 10.5C14.8293 10.5 14.4375 10.8918 14.4375 11.375C14.4375 11.8582 14.8293 12.25 15.3125 12.25C15.7957 12.25 16.1875 11.8582 16.1875 11.375C16.1875 10.8918 15.7957 10.5 15.3125 10.5Z"></path>
                                </svg>
                            </div>
                        </span>
                    </div>
                    <div class="tf-progress-msg" id="freeMessage">
                        @if (config('site_shipping_free_in_amount') > $cart->total_price)
                            @lang('home.Free shipping for orders over') {{config('site_shipping_free_in_amount')}} @lang('home.EGP')
                        @else
                            @lang('home.Congratulations! You\'ve got free shipping!')
                        @endif
                    </div>
                </div>
                @endif

                <div class="tf-mini-cart-wrap" id="cart-parent">
                    @include('website.componants.cart-in-sidebar')
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /shoppingCart -->


