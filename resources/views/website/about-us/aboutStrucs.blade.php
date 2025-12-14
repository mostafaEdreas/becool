@if (!empty($about_strucs))
    <!-- /flat-title -->

    <div class="container"><div class="line"></div></div>
    @foreach ($about_strucs->take(2) as $index => $struc )
        @if ($index  % 2 == 0)
            <section class="flat-spacing-23 flat-image-text-section">
                <div class="container">
                    <div class="tf-grid-layout md-col-2 tf-img-with-text style-4">
                        <div class="tf-image-wrap">
                                <img class="lazyload w-100" data-src="{{ $struc->image_source}}" src="{{ $struc->image_source}}" alt="collection-img">
                        </div>
                        <div class="tf-content-wrap px-0 d-flex justify-content-center w-100">
                            <div>
                                <div class="heading">{{$struc->name}}</div>
                                <div class="text">
                                        {{$struc->text}}                                        
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>   
        @else
            <section class="flat-spacing-15">
                <div class="container">
                    <div class="tf-grid-layout md-col-2 tf-img-with-text style-4">
                        <div class="tf-content-wrap px-0 d-flex justify-content-center w-100">
                            <div>
                                <div class="heading ttt">{{$struc->name}}</div>
                                <div class="text">
                                        {{$struc->text}}
                                </div>
                            </div>
                        </div>
                        <div class="grid-img-group">
                            <div class="tf-image-wrap box-img item-1">
                                <div class="img-style">
                                    <img class="lazyload" src="{{ $struc->image_source}}" data-src="{{ $struc->image_source}}" alt="img-slider">
                                </div>
                            </div>
                            <div class="tf-image-wrap box-img item-2">
                                <div class="img-style">
                                    <img class="lazyload" src="{{ $struc->image_source}}" data-src="{{ $struc->image_source}}" alt="img-slider">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>    
        @endif
    @endforeach
@endif