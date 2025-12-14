<script>
    $(document).ready(function() {
        $(document).on( 'keyup','.getProduct',function(event) {
            let search =  $(this).val() ;
            $('.getProduct').val(search) 
            $.ajax({
            type: "get",
            url: "{{LaravelLocalization::localizeUrl('products/search-suggests')}}",
            data: {'search': search},
            success: function (response) {
                $('.product-search-container').html(response.html)
                $('.product-search-container-mobile').html(response.html_mobile)

            },
            error:function(mes){

                for (let key in mes.responseJSON.errors) {
                    toastr.error(mes.responseJSON.errors[key]);
                }
            }
        });
    });

});

</script>