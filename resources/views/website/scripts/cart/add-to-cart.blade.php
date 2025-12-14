<script>
    $(function () {
        $(document).on('click', '.anc-add-to-cart', function (e) {
            e.preventDefault();
            addToCart($(this))
        });


        $(document).on('click', '.anc-add-to-cart-in-details', function (e) {
            e.preventDefault();
            let quantity = $('#quantity-in-datails').val()
            addToCart($(this),quantity)
        });
    });

    function addToCart(element, quantity = 1) {
        @if(url()->current() == LaravelLocalization::localizeUrl('carts') )
            goToUrl('{{url()->full()}}')
        @endif
        var data = {
                product_stock_id: element.data('stock_id'),
                quantity:quantity
             };

            $.ajax({
                url: '{{LaravelLocalization::localizeUrl("carts")}}',
                method: 'POST',
                data: data,
                success: function (response) {
                    $('#shoppingCart').modal('show')
                    @if(url()->current() == LaravelLocalization::localizeUrl('checkout') )
                        
                        goToUrl('{{url()->full()}}')
                    @else
                        getCart();
                        
                        // show coupon errors
                        console.log(response.wrong_messages);

                        for (let index = 0; index < response.wrong_messages.length; index++) {
                            const wrong_message = response.wrong_messages[index].error;
                            toastr.warning(wrong_message)
                        }
                    @endif
                },
                error: function (xhr, status, error) {
                    errorMessage(xhr, status, error)
                }
            });
    }


</script>