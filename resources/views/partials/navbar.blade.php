
<!-- =====================================
     MIN AYEYAR - SHARED NAVBAR
====================================== -->

<header class="site-header">

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <!-- Restaurant Brand -->
            <a class="navbar-brand brand-name"
               href="{{ route('home') }}">

                မင်းဧရာ

                <span class="brand-subtitle">
                    MIN AYEYAR
                </span>

            </a>

            <!-- Mobile Menu -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="မီနူးဖွင့်ရန်">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="mainNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <!-- HOME -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}"
                            @if(request()->routeIs('home'))
                                aria-current="page"
                            @endif>
                            ပင်မစာမျက်နှာ
                        </a>
                    </li>

                    <!-- ABOUT -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}"
                            @if(request()->routeIs('about'))
                                aria-current="page"
                            @endif>
                            ကျွန်ုပ်တို့အကြောင်း
                        </a>
                    </li>

                    <!-- MENU -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('menu') ? 'active' : '' }}"
                            href="{{ route('menu') }}">
                            အစားအသောက်များ
                        </a>
                    </li>

                    <!-- EXPERIENCE -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('experience') ? 'active' : '' }}"
                            href="{{ route('experience') }}">
                            စားသောက်မှုအတွေ့အကြုံ
                        </a>
                    </li>

                    <!-- EVENT -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('event') ? 'active' : '' }}"
                            href="{{ route('event') }}">
                            သီးသန့်အခမ်းအနား
                        </a>
                    </li>

                    <!-- CONTACT -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">
                            ဆက်သွယ်ရန်
                        </a>
                    </li>

                    <!-- RESERVATION -->
                    <li class="nav-item ms-lg-3">
                        <a
                            class="btn nav-reservation-btn"
                            href="{{ route('reservation') }}">
                            စားပွဲကြိုတင်မှာယူရန်
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

</header>
