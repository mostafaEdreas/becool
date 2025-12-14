<script>
    $(function () {
        $(document).on('click', '.sort-event', function (e) {
            var sort = $(this).data('sort')
            var url =  updateQueryParam('sort', sort)
            goToUrl(url)
        });
    });

</script>