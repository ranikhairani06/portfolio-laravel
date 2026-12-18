<nav class="navbar">
    <div class="nav-container">

        <a href="{{ route('home') }}" class="logo">
            My<span>Portfolio</span>
        </a>

        <ul class="nav-links">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            </li>

            <li>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">About</a>
            </li>

            <li>
                <a href="{{ route('education') }}" class="{{ request()->routeIs('education') ? 'is-active' : '' }}">Education</a>
            </li>

            <li>
                <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') && ! request()->routeIs('projects.dashboard') ? 'is-active' : '' }}">Projects</a>
            </li>

            <li>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
            </li>

            @if (Auth::check() && Auth::user()->role === 'admin')
                <li>
                    <a href="{{ route('post.contacts.index') }}" class="{{ request()->routeIs('post.contacts.*') ? 'is-active' : '' }}">Messages</a>
                </li>
            @endif
        </ul>
        <div class="nav-auth">
            @guest
                <a href="{{ route('login') }}">Login</a>
            @else
                <span>Halo, {{ Auth::user()->name }}</span>
                <a href="{{ route('profile.saya') }}">Profil</a>
                @if (Auth::user()->role === 'admin')
                    {{-- Arahkan tombol Admin ke dashboard pengelolaan project --}}
                    <a href="{{ route('projects.dashboard') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-logout" type="submit">Logout</button>
                </form>
            @endguest
        </div>

    </div>
</nav>
