<!-- header -->
<header class="header-default">
    <nav class="navbar navbar-expand-lg">
        <div class="container-xl">
            <!-- site logo -->
            <a class="navbar-brand" href="{{route('home')}}"><img width="140px" src="{{ asset('storage/'.$settings->logo )}}" alt="logo" /></a>

            <div class="collapse navbar-collapse">
                <!-- menus -->
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('home')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('posts')}}">Posts</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">Pages</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="category.html">Category</a></li>
                            <li><a class="dropdown-item" href="blog-single.html">Blog Single</a></li>
                            <li><a class="dropdown-item" href="blog-single-alt.html">Blog Single Alt</a></li>
                            <li><a class="dropdown-item" href="about.html">About</a></li>
                            <li><a class="dropdown-item" href="contact.html">Contact</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contact</a>
                    </li>
                    <li class="nav-item">
                        @if (isAdmin())
                            <a class="nav-link" href="{{route('admin.dashboard')}}"><i class="icon-speedometer"></i> Dashboard</a>
                        @elseif (isUser())
                            <a class="nav-link" href="{{route('user.dashboard')}}"><i class="icon-speedometer"></i> Dashboard</a>
                        @else
                            <a class="nav-link" href="{{route('login')}}">Login</a>
                        @endif
                    </li>
                </ul>
            </div>

            <!-- header right section -->
            <div class="header-right">
                <div class="header-buttons">
                    <button class="icon-button">
                        @if (isAdmin() || isUser())
                            <a class="text-white" href="{{route('logout')}}"><i class="icon-logout"></i> </a>
                        @else
                            <a class="text-white" href="{{route('login')}}"><i class="icon-login"></i></a>
                        @endif
                    </button>
                    <button class="burger-menu icon-button">
                        <span class="burger-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </nav>
</header>
