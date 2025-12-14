@auth
<script>
    function getWishlistCount() {
        $.ajax({
            url: '{{LaravelLocalization::localizeUrl("wishlists/count")}}',
            method: 'get',
            success: function (response) {
                $('.count-box-wishlist').text(response.count)

            },
            error: function (xhr, status, error) {
                errorMessage(xhr, status, error)
            }
        });
    }
</script>
@endauth