@if($about)
 <!-- /flat-title -->
     <div class="container"><div class="line"></div></div>
     <!-- Shop Collection -->
     <section class="flat-spacing-19 pt_0">
         <div class="container">
             <div class="tf-grid-layout bg_e7e4df gap-0 md-col-2 tf-img-with-text style-3">
                 <div class="tf-content-wrap">
                     <div>
                         <h2 class="heading wow fadeInUp" data-wow-delay="0s">{!! $about->title !!}</h2>
                         <p class="description text_black-2 wow fadeInUp" data-wow-delay="0s">
                             @if(Request::segment(2) === "about-us") 
                                {{ Helper::removeTags($about->text) }}
                             @else
                             
                                 {{ Helper::removeTags($about->text, 250) }}
                             @endif
                           
                         </p>
                         @if(Request::segment(2) !== "about-us") 
                                <a href="{{LaravelLocalization::localizeUrl('about-us')}}" class="tf-btn btn-line">@lang('home.read_more')<i class="icon icon-arrow1-top-left"></i></a>
                        @endif
                        
                     </div>
                 </div>
                 <div class="tf-image-wrap">
                     <img class="lazyload" data-src="{{$about->image_source}}" src="{{Helper::frontFilesPath('images/background/bg1.jpg')}}" alt="collection-img">
                 </div>
             </div>
         </div>
     </section>
    <!-- About End -->
@endif