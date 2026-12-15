@auth()
@include('layouts.navbars.navs.auth')
@endauth

@guest()
@include('jet.public-nav')
@endguest