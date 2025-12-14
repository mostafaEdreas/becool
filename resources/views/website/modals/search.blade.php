<!-- canvasSearch -->
<div class="offcanvas offcanvas-end canvas-search" id="canvasSearch">
    <div class="canvas-wrapper">
        <header class="tf-search-head">
            <div class="title fw-5">
                @lang('home.search')
                <div class="close">
                    <span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></span>
                </div>
            </div>
            <div class="tf-search-sticky">
                <form  action="{{LaravelLocalization::localizeUrl('products')}}" method="GET" class="tf-mini-search-frm">
                    <fieldset class="text">
                        <input type="text" placeholder="Search" class="getProduct" name="text" tabindex="0" value="" aria-required="true" required="">
                    </fieldset>
                    <button class="" type="submit"><i class="icon-search"></i></button>
                </form>
            </div>
        </header>
        <div class="canvas-body p-0">
            <div class="tf-search-content">
                <div class="tf-cart-hide-has-results">
                    <div class="tf-col-content">
                        <div class="tf-search-content-title fw-5">@lang('home.some suggestions')</div>
                        <div class="tf-search-hidden-inner product-search-container-mobile">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /canvasSearch -->