

<form action="{{LaravelLocalization::localizeUrl('logout')}}" method="post" id="logoutform">
    @csrf
</form>
<header id="header" class="header-default header-style-2 header-style-4">
    @include('website.headers.first')
    @include('website.headers.menu')
</header>