<script>
    function getCart() {
           
            $.ajax({
                url: '{{LaravelLocalization::localizeUrl("carts/sidebar")}}',
                method: 'get',
                success: function (response) {
                    let coupon_min_price = {{  $cart?->coupon?->min_price ?? 0 }} 
                    $('#cart-parent').html(response.cart);
                    $('.count-box-cart').text(response.count);
                    let subtotal = parseFloat($('#sub-total-price').text().trim());
                    if(!coupon_min_price  || subtotal < coupon_min_price){
                        $('#coupon-discount-amount').text('0')
                    }
                    let discoun_amount = parseFloat($('#coupon-discount-amount').text().trim());
                    $('.sub-total-price').text(subtotal )
                  
                    $('.sub-sub-total-price').text(subtotal + discoun_amount)
    
                    @if (config('site_shipping_free_in_status'))
                        subtotal = parseFloat($('#sub-total-price').text().trim());
                        let freeShippingAmount = {{ config('site_shipping_free_in_amount') }};
                        let percentage = (subtotal / (freeShippingAmount || 1 )) * 100;
                        let progress =  percentage > 100 ? 100 : percentage ;
                        $('.progress-class').data('progress',progress);
                        $('.progress-class').css('width',progress+'%')
                        if(progress > 99){
                            $('#freeMessage').text("@lang('home.Congratulations! You\'ve got free shipping!')")
                        }else{
                            $('#freeMessage').text("@lang('home.Free shipping for orders over') {{config('site_shipping_free_in_amount')}} @lang('home.EGP')")
                        }
    
                    @endif
                },
                error: function (xhr, status, error) {
                    errorMessage(xhr, status, error)
                }
            });

    }
</script>