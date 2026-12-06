
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Center Booking')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @auth
        <div class="app-layout">
            <aside class="sidebar">
                <a href="{{ route('dashboard') }}" class="brand">
                    <span class="brand-icon">C</span>
                    <span>Center Booking</span>
                </a>

                <div class="sidebar-label">MAIN MENU</div>

                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span>D</span> Dashboard
                </a>
                <a href="{{ route('bookings.index') }}" class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}">
    <span>B</span> Bookings
</a>

@if (auth()->user()->type === 'super_admin')
    <a href="{{ route('employees.index') }}"
       class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
        <span>E</span> Employees
    </a>
@endif

<a href="{{ route('centers.index') }}"
   class="nav-link {{ request()->routeIs('centers.*') ? 'active' : '' }}">
    <span>C</span> Centers
</a>

<a href="{{ route('spaces.index') }}"
   class="nav-link {{ request()->routeIs('spaces.*') ? 'active' : '' }}">
    <span>S</span> Spaces
</a>


                <div class="sidebar-bottom">
                    <div class="user-card">
                        <div class="avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="user-info">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ str_replace('_', ' ', ucfirst(auth()->user()->type)) }}</small>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-button">
                            Sign out
                        </button>
                    </form>
                </div>
            </aside>

            <main class="main-content">
                <header class="topbar">
                    <div>
                        <span class="topbar-label">CENTER BOOKING / ADMIN</span>
                        <h2>@yield('page-heading', 'Dashboard')</h2>
                    </div>

                    <div class="topbar-status">
                        <span class="status-dot"></span>
                        System Online
                    </div>
                </header>

                <div class="page-content">
                    @yield('content')
                </div>

                <footer class="footer">
                    Center Booking Management System
                </footer>
            </main>
        </div>
    @else
        <main class="guest-layout">
            @yield('content')
        </main>
    @endauth

</body>
</html>
