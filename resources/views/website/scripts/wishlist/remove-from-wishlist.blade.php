@auth
<script>
    $(function () {
        $(document).on('click', '.remove-from-wishlist', function (e) {
            e.preventDefault();
            // Get form data
            var  product_stock_id = $(this).data('stock_id') ;
            var element  =  $(this) ;
            $.ajax({
                url: '{{LaravelLocalization::localizeUrl("wishlists")}}/'+product_stock_id,
                method: 'DElETE',
                success: function (response) {

                    element.removeClass('active'); // Remove class
                    element.removeClass('remove-from-wishlist'); // Add class
                    element.addClass('add-to-wishlist'); // Remove class
                    getWishlistCount() ;
                    toastr.success(response.message)
                },
                error: function (xhr, status, error) {
                    errorMessage(xhr, status, error)
                }
            });
        });
    });
</script>
@endauth
