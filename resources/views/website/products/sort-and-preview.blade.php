<div class="tf-shop-control grid-3 align-items-center">
    <div></div>
    <ul class="tf-control-layout d-flex justify-content-center">
        <li class="tf-view-layout-switch sw-layout-2" data-value-layout="tf-col-2">
            <div class="item"><span class="icon icon-grid-2"></span></div>
        </li>
        <li class="tf-view-layout-switch sw-layout-3 active" data-value-layout="tf-col-3">
            <div class="item"><span class="icon icon-grid-3"></span></div>
        </li>
        <li class="tf-view-layout-switch sw-layout-4" data-value-layout="tf-col-4">
            <div class="item"><span class="icon icon-grid-4"></span></div>
        </li>
    </ul>
    <div class="tf-control-sorting d-flex justify-content-end">
        <div class="tf-dropdown-sort" data-bs-toggle="dropdown">
            @php
            $selector  = [
                 'best' => __('home.bestSeller') ,
                 'all' => __('home.all') ,
                 'atz' => __('home.sort') . ' A-Z' ,
                 'zta' => __('home.sort') . ' Z-A' ,
                 'min' => __('home.price-low'),
                 'max' => __('home.price-high'),
                 'old' => __('home.old') ,
                 'new' => __('home.latest') ,
             ]
         @endphp
            <div class="btn-select">
                <span class="text-sort-value ">{{  $selector[request('sort')] ?? __('home.all')}}</span>
                <span class="icon icon-arrow-down"></span>
            </div>
            <div class="dropdown-menu">

                @foreach (  $selector as $key => $select)
                <div class="select-item sort-event" data-sort="{{$key}}" data-sort-value="{{$key}}">
                    <span class="text-value-item">{{$select}}</span>
                </div>
                @endforeach
               
            </div>
        </div>
    </div>
</div>