<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>taut.in — Pengelolaan Tautan Pendek</title>

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- AOS (Animate on Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Toastify Notification CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <!-- CSS Utama Project -->
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}?v={{ time() }}">

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Anti-FOUC: Apply theme before render -->
    <script>
        (function() {
            const t = localStorage.getItem('tautin-theme') ||
                      (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
</head>

<body>
    <!-- Navbar Header -->
    <header class="navbar-wrapper">
        <div class="navbar-container">
            <!-- Brand Logo (Modern Stylized SVG & Typography) -->
            <a href="{{ route('home') }}" class="brand-logo" aria-label="Beranda taut.in">
                <div class="logo-mark">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                    </svg>
                </div>
                <div class="logo-text-group">
                    <span class="logo-text">taut<span class="logo-dot">.</span>in</span>
                </div>
            </a>

            <div class="mobile-nav-controls">
                <button class="btn-theme-toggle" type="button" aria-label="Ganti Tema" title="Ganti Tema">
                    <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 15.3A8.4 8.4 0 0 1 8.7 4.2 8.4 8.4 0 1 0 20 15.3Z"></path>
                        <path d="M17 3.5v3M15.5 5h3M20.5 9v2M19.5 10h2"></path>
                    </svg>
                    <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2.5v2M12 19.5v2M4.93 4.93l1.42 1.42M17.65 17.65l1.42 1.42M2.5 12h2M19.5 12h2M4.93 19.07l1.42-1.42M17.65 6.35l1.42-1.42"></path>
                    </svg>
                </button>
                <button class="mobile-toggle" id="nav-toggle" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>

            <!-- Navigation Links & Actions -->
            <nav class="nav-menu" id="nav-menu">
                <ul class="nav-links">
                    @auth
                        @if(Auth::user()->hasVerifiedEmail())
                            <li><a href="{{ route('shorten.index') }}" class="nav-link {{ request()->routeIs('shorten.*') ? 'active' : '' }}">Buat Tautan</a></li>
                        @endif
                        <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">Dasbor</a></li>
                        @if(Auth::user()->isAdmin())
                            <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a></li>
                        @endif
                    @endauth
                </ul>

                <div class="nav-actions">
                    <!-- Dark/Light Mode Toggle -->
                    <button class="btn-theme-toggle" id="btn-theme-toggle" aria-label="Ganti Tema" title="Ganti Tema">
                        <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 15.3A8.4 8.4 0 0 1 8.7 4.2 8.4 8.4 0 1 0 20 15.3Z"></path>
                            <path d="M17 3.5v3M15.5 5h3M20.5 9v2M19.5 10h2"></path>
                        </svg>
                        <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M12 2.5v2M12 19.5v2M4.93 4.93l1.42 1.42M17.65 17.65l1.42 1.42M2.5 12h2M19.5 12h2M4.93 19.07l1.42-1.42M17.65 6.35l1.42-1.42"></path>
                        </svg>
                    </button>

                    @auth
                        <!-- Professional User Menu Dropdown -->
                        <div class="user-dropdown-wrapper" id="user-dropdown-wrap">
                            <button type="button" class="user-dropdown-trigger" id="user-dropdown-btn" aria-haspopup="true" aria-expanded="false">
                                <span class="user-avatar-gradient">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                <span class="user-firstname">{{ explode(' ', Auth::user()->name)[0] }}</span>
                                <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                            </button>

                            <div class="user-dropdown-menu" id="user-dropdown-menu">
                                <div class="dropdown-user-header">
                                    <div class="header-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                                    <div class="header-info">
                                        <div class="header-name">{{ Auth::user()->name }}</div>
                                        <div class="header-email">{{ Auth::user()->email }}</div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <ul class="dropdown-list">
                                    <li>
                                        <a href="{{ route('profile') }}" class="dropdown-item {{ request()->routeIs('profile*') ? 'active' : '' }}">
                                            <i class="fa-solid fa-user-gear"></i>
                                            <span>Kelola Profil & Sandi</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST" class="dropdown-logout-form">
                                    @csrf
                                    <button type="submit" class="dropdown-logout-btn">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                        <span>Keluar Akun</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-nav-login">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-nav-register">Buat Akun</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- Main App Container -->
    <main class="main-body">

