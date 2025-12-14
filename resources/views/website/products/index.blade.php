@extends('layouts.app')
@section('meta')
    @php echo $metatags @endphp
    @php echo $schema @endphp
@endsection
@section('content')


@if(Request::segment(2) !='products')
    @include('website.products.banner')

@endif
        <section class="flat-spacing-1 product-category">
            <div class="container">
                @include('website.products.sort-and-preview')
                <div class="tf-row-flex">
                    @include('website.products.sidebar')
                    <div class="tf-shop-content wrapper-control-shop">
                        <div class="meta-filter-shop">
                            {{-- <div id="product-count-grid" class="count-text"></div>
                            <div id="product-count-list" class="count-text"></div>
                            <div id="applied-filters"></div>
                            <button id="remove-all" class="remove-all-filters" style="display: none;">Remove All <i class="icon icon-close"></i></button> --}}
                        </div>
                        
                        <div class="tf-grid-layout wrapper-shop tf-col-3" id="gridLayout">
                            <!-- card product 1 -->
                            @foreach ($products  as $cartProduct )
                                @include('website.card-product' , ['cartProduct' => $cartProduct , 'cartProductId' => 'products-page-'.$cartProduct->link ])
                            @endforeach
                            <!-- pagination -->
                            @include('website.products.pagination', ['paginator' => $products ])
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="btn-sidebar-mobile start-0 filterShop">
            <button class="type-hover">
                <i class="icon-open"></i>
                <span class="fw-5">Open Filter</span>
            </button>
        </div>
        <div class="overlay-filter" id="overlay-filter"></div>
         
@endsection
@section('script')
    @include('website.scripts.sort&filter.sort-products')
    @include('website.scripts.sort&filter.filter')
@endsection