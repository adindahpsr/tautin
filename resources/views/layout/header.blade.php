<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>taut.in — Platform Tautan Cerdas, Aman & Terukur</title>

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

            <!-- Mobile Menu Toggle Button -->
            <button class="mobile-toggle" id="nav-toggle" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <!-- Navigation Links & Actions -->
            <nav class="nav-menu" id="nav-menu">
                <ul class="nav-links">
                    @auth
                        <li><a href="{{ route('shorten.index') }}" class="nav-link {{ request()->routeIs('shorten.*') ? 'active' : '' }}">Buat Tautan</a></li>
                        <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">Dasbor</a></li>
                    @endauth
                </ul>

                <div class="nav-actions">
                    <!-- Dark/Light Mode Toggle -->
                    <button class="btn-theme-toggle" id="btn-theme-toggle" aria-label="Ganti Tema" title="Ganti Tema">
                        <i id="theme-icon" class="fa-solid fa-moon"></i>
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
                                        <a href="{{ route('dashboard') }}" class="dropdown-item {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                                            <i class="fa-solid fa-chart-pie"></i>
                                            <span>Dasbor Analitik</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('shorten.index') }}" class="dropdown-item {{ request()->routeIs('shorten.*') ? 'active' : '' }}">
                                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                                            <span>Buat Tautan Baru</span>
                                        </a>
                                    </li>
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
                        <a href="{{ route('register') }}" class="btn-nav-register">Daftar Gratis</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- Main App Container -->
    <main class="main-body">

