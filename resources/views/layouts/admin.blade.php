<!DOCTYPE html>
<html lang="my">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin | MIN AYEYAR')
    </title>

    <link rel="stylesheet"
          href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

    <style>
        body {
            margin: 0;
            background: #F6EFE3;
            font-family: 'Noto Sans Myanmar', sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            display: flex;
            flex-direction: column;
            flex-shrink: 0;

            width: 260px;
            min-height: 100vh;

            padding: 30px 20px;

            background: #35171D;
            color: #F6EFE3;
        }

        .admin-brand {
            display: block;

            margin-bottom: 45px;

            color: #B99A5B;

            font-family: Georgia, serif;
            font-size: 20px;
            letter-spacing: 2px;
            text-decoration: none;
        }

        .admin-brand:hover {
            color: #D7B97C;
        }

        .admin-menu-label {
            margin-bottom: 18px;

            color: #B99A5B;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .admin-navigation {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-nav-link,
        .admin-logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;

            width: 100%;
            padding: 13px 15px;

            border-radius: 5px;

            color: #E5D8CD;

            font-size: 13px;
            text-decoration: none;

            transition:
                background-color .25s ease,
                color .25s ease;
        }

        .admin-nav-link i,
        .admin-logout-btn i {
            width: 19px;
            text-align: center;
        }

        .admin-nav-link:hover,
        .admin-nav-link.active {
            background: #B99A5B;
            color: #241713;
        }

        .admin-sidebar-bottom {
            margin-top: auto;
            padding-top: 30px;
        }

        .admin-sidebar-bottom form {
            margin: 0;
        }

        .admin-logout-btn {
            background: transparent;
            border: 1px solid rgba(185,154,91,.3);

            text-align: left;
            cursor: pointer;
        }

        .admin-logout-btn:hover {
            background: rgba(185,154,91,.13);
            border-color: #B99A5B;
            color: #F6EFE3;
        }

        .admin-main {
            flex: 1;
            min-width: 0;

            background: #F6EFE3;
        }

        .admin-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            min-height: 85px;
            padding: 22px 35px;

            background: #FFFFFF;
            border-bottom: 1px solid #E8DBCA;
        }

        .admin-header-title {
            margin: 0;

            color: #47232B;
            font-size: 19px;
            font-weight: 700;
        }

        .admin-header-role {
            color: #796C65;
            font-size: 12px;
        }

        .admin-content {
            padding: 35px;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                width: 225px;
                padding: 25px 15px;
            }

            .admin-content {
                padding: 25px;
            }
        }

        @media (max-width: 767.98px) {
            .admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
                min-height: auto;
                padding: 20px;
            }

            .admin-brand {
                margin-bottom: 20px;
            }

            .admin-navigation {
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .admin-nav-link {
                flex-shrink: 0;
                width: auto;
                white-space: nowrap;
            }

            .admin-sidebar-bottom {
                margin-top: 15px;
                padding-top: 0;
            }

            .admin-logout-btn {
                width: auto;
            }

            .admin-header {
                min-height: 70px;
                padding: 20px;
            }

            .admin-content {
                padding: 20px;
            }
        }
    </style>

    @stack('styles')

</head>

<body>

<div class="admin-layout">

    <!-- ADMIN SIDEBAR -->
    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}"
           class="admin-brand">

            MIN AYEYAR

        </a>

        <div class="admin-menu-label">
            Administration
        </div>

        <nav class="admin-navigation"
             aria-label="Admin Navigation">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>

                <i class="fa-solid fa-gauge-high"></i>
                Dashboard

            </a>

            <!-- EVENT BOOKINGS -->
            <a href="{{ route('admin.event-bookings.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.event-bookings.*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.event-bookings.*')) aria-current="page" @endif>

                <i class="fa-solid fa-calendar-check"></i>
                Event Bookings

            </a>

            <!-- TABLE RESERVATIONS -->
            <a href="{{ route('admin.reservations.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.reservations.*')) aria-current="page" @endif>

                <i class="fa-solid fa-calendar-days"></i>
                Reservations

            </a>

            <a href="{{ route('admin.menu-items.index') }}">
                <i class="fa-solid fa-utensils"></i>
                Menu Management
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="admin-sidebar-bottom">

            <form action="{{ route('admin.logout') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="admin-logout-btn">

                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout

                </button>

            </form>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <header class="admin-header">

            <h1 class="admin-header-title">
                @yield('page_title', 'Dashboard')
            </h1>

            <span class="admin-header-role">
                Administration
            </span>

        </header>

        <div class="admin-content">
            @yield('content')
        </div>

    </main>

</div>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>
</html>
