<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Recipe Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FAF3E0;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding-top: 70px;
            color: #3E2723;
        }

        .navbar-custom {
            background-color: #8B4513 !important;
            backdrop-filter: blur(4px);
        }

        .navbar-brand, .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .navbar-brand:hover, .nav-link:hover {
            color: #FFD39B !important;
        }

        .nav-link.active {
            font-weight: bold;
            color: #FFD39B !important;
            border-bottom: 2px solid #FFD39B;
        }

        .container-card {
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-top: 40px;
        }

        .btn-primary {
            background-color: #D2691E;
            border-color: #D2691E;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #b35415;
            border-color: #b35415;
        }

        .site-footer {
            width: 100%;
            padding: 0.35rem 0;
            font-size: 0.9rem;
            line-height: 1.2;
            margin-top: 0.75rem;
        }

        main .container {
            padding-bottom: 1.25rem;
        }

        @media (max-width: 576px) {
            body { padding-top: 110px; }
        }
    </style>

    @push('styles')
    <style>
    .site-footer .container {
        padding-top: 0;
        padding-bottom: 0;
    }
    </style>
    @endpush
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm" style="background-color: rgba(39, 39, 39, 0.9); backdrop-filter: blur(8px);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Recipe Manager</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('recipes.*') ? 'active' : '' }}" href="{{ route('recipes.index') }}">Recipes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>



    {{-- Page Content --}}
    <main class="flex-fill">
        <div class="container">
            @yield('content')
        </div>
    </main>

    {{-- footer stays at the bottom --}}
    <footer class="site-footer mt-auto">
        <div class="container text-center">
            <small class="text-muted fw-bold">&copy; {{ date('Y') }} Recipe Manager</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

