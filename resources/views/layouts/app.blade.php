
<!DOCTYPE html>

<html lang="{{ $lang }}" dir="{{ $lang == 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        @include('website.head')
        <script>
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '1165795081543457');
            fbq('track', 'PageView');
        </script>
        <script type="text/javascript">
            (function(c,l,a,r,i,t,y){
                c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
                t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
                y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
            })(window, document, "clarity", "script", "tyi2nvmi5x");
        </script>
    </head>

    <body class="preload-wrapper color-primary-8 color-main-text-2">
        <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=1165795081543457&ev=PageView&noscript=1"
        /></noscript>
<!-- End Meta Pixel Code -->
        @include('website.loader')
        <div id="wrapper">
            @include('website.headers.announcement-bar')
            @include('website.headers.index')
            @yield('content')
            <!-- Footer -->
            @include('website.footer.index')
        </div>
        @include('website.modals.index')
        <div class="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
            @include('website.headers.mobile-menu')
        </div>
        <!-- Footer End -->
        @include('website.socialite-and-scroltop')
        <!-- Designed by Mohamed Seif -->
        <!-- Modal -->
        @include('website.scripts.index')
        @include('website.scripts.session-messages')

        @yield('script')


    </body>

</html>
