@if($about)
        <!-- Shop Collection -->
                <!-- /Shop Collection -->
                        <!-- flat-title -->
        <section class="flat-spacing-9">
                <div class="container">
                        <div class="flat-title my-0">
                                <span class="title">{!! $about->title !!}</span>
                                <p class="sub-title text_black-2">
                                        {{Helper::removeTags($about->text) }}                                
                                </p>
                        </div>
                </div>
        </section>

@endif