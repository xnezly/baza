<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/css/style.css?v=1">
    @yield('title', '')
</head>
<body>
<header>
    <!-- Top Bar: Logo (center) + Auth Buttons (right) -->
    <div class="container py-3">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Left spacer for centering (empty on mobile, visible on desktop) -->
            <div class="d-none d-lg-block" style="width: 200px;"></div>

            <!-- Center: Logo -->
            <div class="logo-wrapper text-center flex-grow-1">
                <a href="/">
                    <img src="/img/logo.png" alt="Кедровый" style="max-height: 200px;">
                </a>
            </div>
            <!-- Right: Auth Buttons -->
            <div class="auth-buttons d-flex align-items-center gap-2" style="width: 200px;">
                @guest()
                    <a href="/login" class="btn btn-outline-success btn-sm rounded-pill px-4 fw-semibold">
                        Вход
                    </a>
                    <a href="/register" class="btn btn-success btn-sm rounded-pill px-4 fw-semibold">
                        Регистрация
                    </a>
                @endguest

                @auth()
                        @auth
                            @if(Auth::user()->is_admin)
                                {{-- Ссылка на заявки --}}
                                <a href="{{ route('admin.applications.index') }}"
                                   class="nav-link text-success fw-semibold me-2"
                                   title="Заявки на бронирование">
                                    Заявки
                                </a>

                                {{-- Ссылка на услуги --}}
                                <a href="{{ route('admin.services.index') }}"
                                   class="nav-link text-success fw-semibold me-2"
                                   title="Управление услугами">
                                    Услуги
                                </a>

                                <a href="{{ route('admin.rooms.index') }}"
                                   class="nav-link text-success fw-semibold me-2"
                                   title="Управление услугами">
                                    Номера
                                </a>
                            @endif
                        @endauth

                    <span class="text-success fw-semibold me-2 d-none d-lg-flex align-items-center">
            {{ Auth::user()->name }}
        </span>
                    <a href="/cabinet" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                        Кабинет
                    </a>

                    <!-- Logout Form -->
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold"
                                title="Выйти">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                                 viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                      d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                                <path fill-rule="evenodd"
                                      d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                            </svg>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="main-nav">
        <div class="container">
            <div class="nav-wrapper text-center">
                <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">ГЛАВНАЯ</a>
                <span class="nav-separator">|</span>
                <a href="/about" class="nav-link {{ request()->is('about') ? 'active' : '' }}">ОПИСАНИЕ</a>
                <span class="nav-separator">|</span>
                <a href="/rooms" class="nav-link {{ request()->is('rooms') ? 'active' : '' }}">НОМЕРА</a>
                <span class="nav-separator">|</span>
                <a href="/services" class="nav-link {{ request()->is('services') ? 'active' : '' }}">УСЛУГИ</a>
                <span class="nav-separator">|</span>
                <a href="/booking" class="nav-link {{ request()->is('booking') ? 'active' : '' }}">БРОНИРОВАНИЕ</a>
                <span class="nav-separator">|</span>
                <a href="/contacts" class="nav-link {{ request()->is('contacts') ? 'active' : '' }}">КОНТАКТЫ</a>
            </div>
        </div>
    </nav>

    <!-- Promo Bar -->
    <div class="promo-bar alert alert-success alert-dismissible fade show m-0 rounded-0" role="alert">
        <div class="container text-center">
            <small>Специальное предложение! Скидка 10% на все номера при бронировании на 3 ночи!</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</header>
<main>
    @yield('content', '')
</main>
<footer class="site-footer">
    @yield('footer', '')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-title">Контактная информация</h5>
                <div class="footer-content">
                    <p class="footer-link">Информация</p>
                </div>
            </div>

            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-title">Полезные ссылки</h5>
                <div class="footer-content">
                    <a href="/" class="footer-link {{ request()->is('/') ? 'active' : '' }}">Главная</a>
                    <a href="/about" class="footer-link {{ request()->is('about') ? 'active' : '' }}">Описание</a>
                    <a href="/rooms" class="footer-link {{ request()->is('rooms') ? 'active' : '' }}">Номера</a>
                    <a href="/contacts" class="footer-link {{ request()->is('contacts') ? 'active' : '' }}">Контакты</a>
                </div>
            </div>

            <div class="col-md-4">
                <h5 class="footer-title">Мы в социальных сетях</h5>
                <div class="footer-content">
                    <div class="social-links">
                        <a href="https://instagram.com" target="_blank" class="social-link" title="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor"
                                 viewBox="0 0 16 16">
                                <path
                                    d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center py-3">
                <div class="col-12 text-center">
                    <p class="mb-0 small">&copy; {{ date('Y') }} Кедровый. Все права защищены.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="/js/phone-mask.js?v=1"></script>
</body>
</html>
