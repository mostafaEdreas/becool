
<script type="text/javascript" src="{{Helper::frontFilesPath('js/jquery.min.js') }}"></script>

<script type="text/javascript" src="{{Helper::frontFilesPath('js/bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{Helper::frontFilesPath('js/swiper-bundle.min.js') }}"></script>
<script type="text/javascript" src="{{Helper::frontFilesPath('js/carousel.js') }}"></script>
<script type="text/javascript" src="{{Helper::frontFilesPath('js/bootstrap-select.min.js') }}"></script>
<script type="text/javascript" src="{{Helper::frontFilesPath('js/lazysize.min.js') }}"></script>
<script type="text/javascript" src="{{Helper::frontFilesPath('js/bootstrap-select.min.js') }}"></script>
<script type="text/javascript" src="{{Helper::frontFilesPath('js/count-down.js') }}"></script>
<script type="text/javascript" src="{{Helper::frontFilesPath('js/wow.min.js') }}"></script>
@if ( in_array(Request::segment(2),['category','brand', 'products']))
    <script type="text/javascript" src="{{Helper::frontFilesPath('js/shop.js') }}"></script>
    <script type="text/javascript" src="{{Helper::frontFilesPath('js/nouislider.min.js') }}"></script>
@endif

<script type="text/javascript" src="{{Helper::frontFilesPath('js/main.js') }}"></script>
{{--
<script type="module" src="{{Helper::frontFilesPath('js/multiple-modal.js') }}"></script>

--}}
<script type="module" src="{{Helper::frontFilesPath('js/zoom.js') }}"></script>


<script>
    window.REQUIRED_CODE_ERROR_MESSAGE = 'Please choose a country code';
    window.LOCALE = 'en';
    window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

    window.REQUIRED_ERROR_MESSAGE = "This field cannot be left blank. ";

    window.GENERIC_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

    window.translation = {
        common: {
            selectedList: '{quantity} list selected',
            selectedLists: '{quantity} lists selected'
        }
    };

    var AUTOHIDE = Boolean(0);
</script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    function updateQueryParam(key, value) {
        // Get the current URL
        let url = new URL(window.location.href);

        url.searchParams.set(key, value);


        return url.toString(); // Return the updated URL
    }

    function goToUrl(url) {
        window.location.href = url;
    }

    $(document).ready(function() {
        $('.select2').select2();
    })
</script>
@include('website.scripts.ajaxsetup')
@include('website.scripts.cart.remove-from-cart')
@include('website.scripts.cart.update-product-in-cart')
@include('website.scripts.wishlist.get-wishlist')
@include('website.scripts.cart.get-cart-json')
@include('website.scripts.cart.add-to-cart')
@include('website.scripts.wishlist.add-to-wishlist')
@include('website.scripts.wishlist.remove-from-wishlist')
@include('website.scripts.search.search-suggests')