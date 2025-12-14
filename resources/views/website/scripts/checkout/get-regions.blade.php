<script>
    $(function(){
        $(document).on('change','.get-regions', function () {
            let country_id = $(this).val() ;

            getRegions(country_id ,function(response) {
                if(response.status){
                    $('#region-container').html(response.html)
                }
            })
        })


        $(document).on('change','.get-regions-edit', function () {
            let country_id = $(this).val() ;
            let element = $(this) ;

            getRegions(country_id ,function(response) {
                if(response.status){
                    element.closest('.edit-form-address').find('.region-container').html(response.html)
                }
            })
        })
    })

    function getRegions(country_id ,callback){
        $.ajax({
                url: "{{LaravelLocalization::localizeUrl('addresses/get-regions')}}",
                method: 'GEt',
                data: {'country_id': country_id},
                success: function(response){
                    callback({
                        'status': true ,
                        'html': response.html,
                    })


                },
                error: function (xhr, status, error) {
                    callback({
                        'status': false ,
                    })
                    errorMessage(xhr, status, error)
                }

            })
    }
</script>