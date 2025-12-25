<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'StarTech Clone')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite CSS (This loads your app.css which should include header.css) -->
    @vite(['resources/css/app.css'])
    
    <!-- Page-specific styles -->
    @stack('styles')
</head>
<body>

<!-- ================= STICKY HEADER WRAPPER ================= -->
<div class="sticky-header-wrapper">
    <!-- ================= TOP HEADER ================= -->
    <div class="header-top d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="top-left">
                <span><i class="fas fa-store"></i> 20+ Physical Stores</span>
                <span><i class="fas fa-shipping-fast"></i> Fast Delivery</span>
            </div>
            <div class="top-right">
                @auth
                <span>Welcome, {{ Auth::user()->name }}</span>
                <a href="{{ route('logout') }}">Logout</a>
                @else
                <a href="{{ route('login') }}">Login</a>
                <span>|</span>
                <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- ================= MAIN HEADER ================= -->
    <header class="main-header">
        <div class="container">
            <div class="header-row">
                <!-- Mobile Hamburger -->
                <button class="hamburger d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- Logo -->
                <a href="{{ url('/') }}" class="logo">
                    <i class="fas fa-laptop"></i>
                    TechStore
                </a>

                <!-- Desktop Search -->
                <div class="search-box d-none d-md-flex">
                    <input type="text" placeholder="Search products...">
                    <button type="button"><i class="fas fa-search"></i></button>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <!-- Cart Icon (Mobile only) -->
                    <a href="#" class="cart-icon d-md-none">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="count">0</span>
                    </a>
                    
                    <!-- View Cart Button (Desktop only) -->
                    <a href="#" class="cart-btn d-none d-md-flex">
                        <i class="fas fa-shopping-cart"></i>
                        View Cart
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= DESKTOP NAV ================= -->
    <nav class="desktop-nav d-none d-md-block">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="#" class="active">Desktop</a></li>
                <li><a href="#">Laptop</a></li>
                <li><a href="#">Component</a></li>
                <li><a href="#">Monitor</a></li>
                <li><a href="#">Power</a></li>
                <li><a href="#">Phone</a></li>
                <li><a href="#">Tablet</a></li>
                <li><a href="#">Office Equipment</a></li>
                <li><a href="#">Camera</a></li>
                <li><a href="#">Security</a></li>
                <li><a href="#">Networking</a></li>
            </ul>
        </div>
    </nav>
</div>

<!-- ================= MOBILE MENU ================= -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <h5>Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <!-- Mobile Search -->
        <div class="mobile-search mb-4">
            <input type="text" placeholder="Search products...">
        </div>

        <!-- Mobile Navigation -->
        <ul class="mobile-nav">
            <li><a href="#" class="active">Desktop</a></li>
            <li><a href="#">Laptop</a></li>
            <li><a href="#">Component</a></li>
            <li><a href="#">Monitor</a></li>
            <li><a href="#">Power</a></li>
            <li><a href="#">Phone</a></li>
            <li><a href="#">Tablet</a></li>
            <li><a href="#">Office Equipment</a></li>
            <li><a href="#">Camera</a></li>
            <li><a href="#">Security</a></li>
            <li><a href="#">Networking</a></li>
            <li><a href="#">Software</a></li>
            <li><a href="#">Server & Storage</a></li>
            <li><a href="#">Accessories</a></li>
            <li><a href="#">Gadget</a></li>
            <li><a href="#">Gaming</a></li>
            <li><a href="#">TV</a></li>
            <li><a href="#">Appliance</a></li>
        </ul>
    </div>
</div>

<!-- Main Content -->
@yield('content')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Page-specific scripts -->
@stack('scripts')

</body>
</html>