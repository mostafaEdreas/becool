<script>
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'lang': '{{$lang}}'
            }
        });

    });
    function errorMessage(xhr, status, error) {
        if (xhr.responseJSON) {
        // Laravel-style error response (validation errors)
            if (xhr.responseJSON.errors) {
                for (const [field, messages] of Object.entries(xhr.responseJSON.errors)) {
                    messages.forEach(message => {
                        toastr.error(message, `${field}`);
                    });
                }
            } else {
                // Handle non-validation errors (general errors)
                toastr.error(xhr.responseJSON.message || 'An unknown error occurred.');
            }
        } else {
            // Handle case where response is not JSON
            toastr.error('Unexpected Error: ' + xhr.responseText);
        }
    }
</script>