@auth
<script>
    $(function () {
        $(document).on('click', '.add-to-wishlist', function (e) {
            e.preventDefault();
            var element  =  $(this) ;
            // Get form data
            var data = {
                product_stock_id: $(this).data('stock_id'),
             };

            $.ajax({
                url: '{{LaravelLocalization::localizeUrl("wishlists")}}',
                method: 'POST',
                data: data,
                success: function (response) {

                    element.addClass('active'); // Add class
                    element.addClass('remove-from-wishlist'); // Add class
                    element.removeClass('add-to-wishlist'); // Remove class
                    getWishlistCount()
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