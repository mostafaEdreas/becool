<script>
    $(function () {
        $(document).on('click', '.tf-mini-cart-remove', function (e) {
            e.preventDefault();
            let element = $(this);
            removeFromCart($(this),function(success){
                if(success){
                    let unique_class = element.closest('.product-item').data('unique-class');
                    $('.'+unique_class).remove();
                   
                }
            })
        });


        $(document).on('click', '.cart-page-remove', function (e) {
            e.preventDefault();
            let element = $(this);
            removeFromCart($(this) ,function(success){
                if(success){
                    let unique_class = element.closest('.product-item').data('unique-class');
                    $('.'+unique_class).remove();
                    
                }
            })
        });
    });

    function removeFromCart(element , callback) {
        var  product_stock_id = element.data('stock_id') ;
            $.ajax({
                url:'{{ LaravelLocalization::localizeUrl("carts") }}/'+product_stock_id,
                method: 'DElETE',
                success: function (response) {
                    toastr.success(response.message)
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
                        callback(true)
                    @endif

                },
                error: function (xhr, status, error) {
                    errorMessage(xhr, status, error)
                    callback(false)
                }
            });
    }
</script>

