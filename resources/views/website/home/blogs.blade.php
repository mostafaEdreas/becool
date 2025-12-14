@if(!$blogs->isEmpty())
        <!-- blog-grid-main -->
        <div class="blog-grid-main">
            <div class="container">
                <div class="flat-title flex-row justify-content-center px-0">
                    <span class="title wow fadeInUp" data-wow-delay="0s">@lang('home.blogs')</span>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                    <div class="col-xl-4 col-md-6 col-12">
                        <div class="blog-article-item">
                            <div class="article-thumb">
                                <a href="{{LaravelLocalization::localizeUrl('blog/'.$blog->link)}}">
                                    <img class="lazyload" data-src="{{$blog->image_source}}" src="{{$blog->image_source}}" alt="img-blog">
                                </a>
                                <div class="article-label">
                                    <a href=" {{LaravelLocalization::localizeUrl('blog/'.$blog->link)}}" class="tf-btn btn-sm radius-3 btn-fill animate-hover-btn">@lang('home.articals')</a>
                                </div>
                            </div>
                            <div class="article-content">
                                <div class="article-title">
                                    <a href="{{LaravelLocalization::localizeUrl('blog/'.$blog->link)}} " class="">{{$blog->title}}</a>
                                </div>
                                <div class="article-btn">
                                   <a href="{{LaravelLocalization::localizeUrl('blog/'.$blog->link)}}" class="tf-btn btn-line fw-6">@lang('home.read_more')<i class="icon icon-arrow1-top-left"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- /blog-grid-main -->
@endif