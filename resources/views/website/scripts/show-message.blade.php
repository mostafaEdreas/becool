
<script>
    $(document).ready(function() {
        $('{{$formName}}').submit(function(event) {
            event.preventDefault(); // Prevent form submission
            var formData = $(this).serialize();
            $.ajax({
            type: "post",
            url: "{{$urlForm}}",
            data: formData,
            success: function (response) {
                $('{{$formName}}')[0].reset();
                window.location.href = "{{LaravelLocalization::LocalizeUrl('contact-us/thanks')}}";
               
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