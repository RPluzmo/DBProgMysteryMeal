<header class="navbar">
    <div class="navbar__inner">
        <a href="{{ route('dashboard') }}" class="navbar__brand">
            <span class="navbar__brand-mark">xd</span>
            <span class="navbar__brand-text">
                <strong>Receptes</strong>
            </span>
        </a>

        <nav class="navbar__nav">
            <a href="{{ route('dashboard') }}#recipes">Receptes</a>
            <a href="{{ route('dashboard') }}#favorites">Favorīti</a>
            <a href="{{ route('leaderboard') }}">Leaderboards</a>
            @auth
                <a href="{{ route('dashboard') }}#custom-recipes">Mana recepte</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Admins</a>
                @endif
                <span class="navbar__user">Sveiks, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="navbar__form">
                    @csrf
                    <button type="submit" class="button button--secondary">Iziet</button>
                </form>
            @else
                <a href="{{ route('login') }}">Ielogoties</a>
                <a href="{{ route('register') }}" class="button button--primary">Reģistrēties</a>
            @endauth
        </nav>
    </div>
</header>
