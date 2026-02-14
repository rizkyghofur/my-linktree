<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'My Linktree') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButton = document.getElementById('darkModeToggle');
            const icon = toggleButton.querySelector('i');
            
            // Function to update icon based on mode
            function updateIcon(isDark) {
                if (isDark) {
                    icon.classList.remove('bi-moon-stars');
                    icon.classList.add('bi-sun');
                } else {
                    icon.classList.remove('bi-sun');
                    icon.classList.add('bi-moon-stars');
                }
            }

            // Initial icon state
            updateIcon(document.documentElement.classList.contains('dark-mode'));

            toggleButton.addEventListener('click', function() {
                document.documentElement.classList.toggle('dark-mode');
                const isDark = document.documentElement.classList.contains('dark-mode');
                
                // Save preference
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
                
                // Update icon
                updateIcon(isDark);
            });
        });
    </script>
    
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --bg-body: #f8f9fa;
            --bg-card: #ffffff;
            --text-color: #212529;
            --border-color: rgba(0,0,0,0.05);
        }

        /* Dark Mode Override */
        html.dark-mode body {
            --bg-body: #1a1d20;
            --bg-card: #212529;
            --text-color: #e9ecef;
            --border-color: rgba(255,255,255,0.05);
            background-color: var(--bg-body);
            color: var(--text-color);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-color);
            transition: background-color 0.3s, color 0.3s;
        }

        /* Navbar */
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            background: var(--bg-card) !important;
            transition: background-color 0.3s;
        }
        .navbar-brand {
            font-weight: 600;
            color: var(--primary-color) !important;
            transition: color 0.3s;
        }
        
        /* Cards */
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s, background-color 0.3s;
            background-color: var(--bg-card);
            color: var(--text-color);
        }
        
        /* Dark Mode Component Overrides */
        html.dark-mode .navbar-brand {
            color: #a3b8ff !important;
        }
        html.dark-mode .navbar-light .navbar-nav .nav-link {
            color: rgba(255,255,255,0.7);
        }
        html.dark-mode .navbar-light .navbar-nav .nav-link:hover,
        html.dark-mode .navbar-light .navbar-nav .nav-link.active {
            color: #fff;
        }
        html.dark-mode .navbar-toggler-icon {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        
        /* Forms */
        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background-color: #2c3034;
            border-color: #495057;
            color: #e9ecef;
        }
        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus {
            background-color: #2c3034;
            border-color: var(--primary-color);
            color: #e9ecef;
        }
        html.dark-mode .form-control::placeholder {
             color: #adb5bd;
        }

        /* Dropdowns */
        html.dark-mode .dropdown-menu {
            background-color: #212529;
            border-color: #373b3e;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.5);
        }
        html.dark-mode .dropdown-item {
            color: #e9ecef;
        }
        html.dark-mode .dropdown-item:hover, 
        html.dark-mode .dropdown-item:focus {
            background-color: #373b3e;
            color: #fff;
        }
        html.dark-mode .dropdown-divider {
            border-top-color: #373b3e;
        }

        /* Tables (if used anywhere) */
        html.dark-mode .table {
            color: #e9ecef;
            --bs-table-bg: transparent;
        }
        html.dark-mode .table-striped > tbody > tr:nth-of-type(odd) > * {
            --bs-table-accent-bg: rgba(255,255,255,0.05);
            color: #e9ecef;
        }
        
        /* List Groups */
        html.dark-mode .list-group-item {
             background-color: #212529;
             color: #e9ecef;
             border-color: rgba(255,255,255,0.125);
        }

        /* Dark Mode Text Fixes */
        html.dark-mode .text-muted {
            color: #adb5bd !important;
        }
        html.dark-mode .text-dark {
            color: #f8f9fa !important;
        }
        
        /* Card Headers */
        html.dark-mode .card-header {
            background-color: rgba(255,255,255,0.05);
            border-bottom-color: rgba(255,255,255,0.1);
            color: #e9ecef;
        }
        
        /* Override bg-white in dark mode */
        html.dark-mode .bg-white {
            background-color: transparent !important;
            color: #e9ecef !important;
        }

        /* Badges */
        html.dark-mode .badge.bg-light {
            background-color: rgba(255,255,255,0.1) !important;
            color: #e9ecef !important;
            border-color: rgba(255,255,255,0.2) !important;
        }

        /* Buttons */
        html.dark-mode .btn-outline-secondary {
            color: #e9ecef;
            border-color: #6c757d;
        }
        html.dark-mode .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: #fff;
        }
        
        html.dark-mode .btn-outline-light {
            color: #e9ecef;
            border-color: rgba(255,255,255,0.2);
        }
        html.dark-mode .btn-outline-light:hover {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
        }

        html.dark-mode .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
    </style>
    <script>
        // Check for saved user preference, if any, on load of the website
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark-mode');
        } else {
            document.documentElement.classList.remove('dark-mode');
        }
    </script>
</head>
<body class="{{ (request()->cookie('theme') ?? 'light') == 'dark' ? 'dark-mode' : '' }}">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white mb-4">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="bi bi-link-45deg"></i> {{ config('app.name', 'My Linktree') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('links.index') }}">{{ __('messages.my_links') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('links.create') }}">{{ __('messages.add_new_link') }}</a>
                            </li>
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Dark Mode Toggle -->
                        <li class="nav-item me-2">
                            <button class="btn nav-link" id="darkModeToggle" title="Toggle Dark Mode">
                                <i class="bi bi-moon-stars"></i>
                            </button>
                        </li>

                        <!-- Language Switcher -->
                        <li class="nav-item dropdown">
                            <a id="navbarDropdownLang" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <i class="bi bi-globe"></i> {{ strtoupper(app()->getLocale()) }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownLang">
                                <a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">English</a>
                                <a class="dropdown-item" href="{{ route('lang.switch', 'id') }}">Bahasa Indonesia</a>
                            </div>
                        </li>

                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <h6 class="dropdown-header">
                                        {{ __('messages.welcome') }}, {{ Auth::user()->name }}
                                    </h6>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person-gear me-1"></i> {{ __('messages.edit_profile') }}
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-1"></i> {{ __('messages.logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
