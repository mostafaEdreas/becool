

<div class="tf-shop-sidebar sidebar-filter canvas-filter left">
    <div class="canvas-wrapper">
        <div class="canvas-header d-flex d-xl-none">
            <div class="filter-icon">
                <span class="icon icon-filter"></span>
                <span>@lang('home.filter')</span>
            </div>
            <span class="icon-close icon-close-popup close-filter"></span>
        </div>
        <div class="canvas-body">
            <div class="widget-facet wd-categories">
                <div class="facet-title" data-bs-target="#categories" data-bs-toggle="collapse" aria-expanded="true" aria-controls="categories">
                    <span>@lang('home.categories')</span>
                    <span class="icon icon-arrow-up"></span>
                </div>
                <div id="categories" class="collapse show">
                    <ul class="list-categoris current-scrollbar mb_36">
                        @foreach ($categoriesFilter as $categoryFilter)
                            
                            @if(Request::segment(2) === 'category')
                                <li class="cate-item @if(Request::segment(3) === $categoryFilter->link) 'current' @endif"><a href="{{LaravelLocalization::LocalizeUrl('category/'.$categoryFilter->link)}}?{{ http_build_query(request()->query()) }}"><span>{{$categoryFilter->name}}</span></a></li>
                            @else
                                <li class="cate-item"><a href="{{ request()->fullUrlWithQuery(['category' => $categoryFilter->link])}}"><span>{{$categoryFilter->name}}</span></a></li>
                            @endif
                        @endforeach
                       
                    </ul>
                </div>
            </div>
   
            <form action="{{url()->current()}}" id="facet-filter-form" id="frm-filter" class="facet-filter-form">
                <div class="widget-facet">
                    <div class="facet-title" data-bs-target="#availability" data-bs-toggle="collapse" aria-expanded="true" aria-controls="availability">
                        <span>@lang('home.availability')</span>
                        <span class="icon icon-arrow-up"></span>
                    </div>
                    <div id="availability" class="collapse show">
                        <ul class="tf-filter-group current-scrollbar mb_36">
                            <li class="list-item d-flex gap-12 filter align-items-center">
                                <input type="radio" value="all" @checked(!request('availability') || ( request('availability') && request('availability') == 'all') )  name="availability" class="tf-check" id="all">
                                <label for="all" class="label"><span>@lang('home.all')</span>&nbsp;<span>({{$all}})</span></label>
                            </li>
                            <li class="list-item d-flex gap-12 filter align-items-center">
                                <input type="radio" @checked(request('availability') &&  request('availability') == 'hasStock')  value="hasStock" name="availability" class="tf-check" id="inStock">
                                <label for="inStock" class="label"><span>@lang('home.In Stock')</span>&nbsp;<span>({{$inStock}})</span></label>
                            </li>
                            <li class="list-item d-flex gap-12 filter align-items-center">
                                <input type="radio" @checked(request('availability') &&  request('availability') == 'doesntHaveStock') name="availability" value="doesntHaveStock" class="tf-check" id="outStock">
                                <label for="outStock" class="label"><span>@lang('home.out of stock')</span>&nbsp;<span>({{$outOfStock}})</span></label>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="widget-facet wrap-price">
                    <div class="facet-title" data-bs-target="#price" data-bs-toggle="collapse" aria-expanded="true" aria-controls="price">
                        <span>@lang('home.price')</span>
                        <span class="icon icon-arrow-up"></span>
                    </div>
                    <div id="price" class="collapse show">
                        <div class="widget-price filter-price">
                            <div class="price-val-range " id="price-value-range" data-min="0" data-max="100000"></div>
                           <input type="hidden" name="max_price" id="max_price">
                           <input type="hidden" name="min_price" id="min_price">

                            <div class="box-title-price">
                                <span class="title-price">@lang('home.price') :</span>
                                <div class="caption-price">
                                    <div class="price-val" id="price-min-value" data-currency="EGP"></div>
                                    <span>-</span>
                                    <div class="price-val" id="price-max-value" data-currency="EGP"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="widget-facet">
                    <div class="facet-title" data-bs-target="#brand" data-bs-toggle="collapse" aria-expanded="true" aria-controls="brand">
                        <span>@lang('home.brands')</span>
                        <span class="icon icon-arrow-up"></span>
                    </div>
                    <div id="brand" class="collapse show">
                        <ul class="tf-filter-group current-scrollbar mb_36">
                            @foreach ($brands as $brand  )
                                @if(Request::segment(2) === 'brand')
                                    <li class="cate-item @if(Request::segment(3) === $brand->link) 'current' @endif "><a href="{{LaravelLocalization::LocalizeUrl('brand/'.$brand->link)}}?{{ http_build_query(request()->query()) }}"><span>{{$brand->name}}</span></a></li>
                                @else
                                    <li class="cate-item"><a href="{{ request()->fullUrlWithQuery(['brand' => $brand->link])}}"><span>{{$brand->name}}</span></a></li>
                                @endif                  
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="widget-facet">
                    <div class="facet-title" data-bs-target="#att" data-bs-toggle="collapse" aria-expanded="true" aria-controls="brand">
                        <span>@lang('home.attributes')</span>
                        <span class="icon icon-arrow-up"></span>
                    </div>
                    <div id="att" class="collapse show">
                        <ul class="tf-filter-group current-scrollbar mb_36">
                            @foreach ($values as $value  )
                                    <li class="cate-item"><a href="{{ request()->fullUrlWithQuery(['value' => $value->id])}}"><span>{{$value->value}}</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>