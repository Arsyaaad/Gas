<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="style.css">

        <title>Ayok Gas</title>

      
    </head>
    <body>
        <nav class="navbar">
            <div class="container">
                <a href="" class="logo">Halo bang.....</a>
                <ul class="menu">
                    <li><a href="">Menu</a></li>
                    <li><a href="">Product</a></li>
                    @if (Auth::check())
                    <li><a href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>{{ Auth::user()->name }}</a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
</div>
</li>
                @else
                    <li><a href="login">Login</a></li>
                @endif
            </ul>
</ul>
        <div class="tombol">&#9776;</div>
</div>
        </nav>
<h1>Welcome to Ayok Gas</h1>
<p>lorem ipsum dolor sit amet blabalblabalblablabala lorem ipsum dolor sit amet blabalblabalblablabala lorem ipsum dolor sit amet blabalblabalblablabala 
lorem ipsum dolor sit amet blabalblabalblablabala lorem ipsum dolor sit amet blabalblabalblablabala lorem ipsum dolor sit amet blabalblabalblablabala
lorem ipsum dolor sit amet blabalblabalblablabala lorem ipsum dolor sit amet blabalblabalblablabala lorem ipsum dolor sit amet blabalblabalblablabala</p>

<h2 class="hh"> Gallery</h2>
<img src="">
</body>

</html>
