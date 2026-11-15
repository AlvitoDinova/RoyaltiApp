<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Royalti App</title>
    
    <!-- Google Fonts (Poppins) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Centralized SaaS Theme CSS Architecture -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    
    @stack('styles')
</head>
<body>

<!-- Lightweight Page Loading Overlay Component -->
<x-loading-overlay />

<div class="d-flex" id="wrapper">
    <!-- Mobile Backdrop Overlay -->
    <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

    <!-- White Enterprise SaaS Sidebar -->
    <aside id="sidebar-wrapper">
        <div class="sidebar-heading">
            <div class="brand-icon">
                <i class="bi bi-music-note-beamed"></i>
            </div>
            <span>Royalti <span class="brand-accent">App</span></span>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ active_sidebar(['/', 'dashboard*']) }}">
                        <i class="bi bi-grid-1x2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/composers') }}" class="nav-link {{ active_sidebar('composers*') }}">
                        <i class="bi bi-people"></i>
                        <span>Composer</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/assets') }}" class="nav-link {{ active_sidebar('assets*') }}">
                        <i class="bi bi-music-note-list"></i>
                        <span>Asset Lagu</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/contracts') }}" class="nav-link {{ active_sidebar('contracts*') }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Kontrak</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/invoices') }}" class="nav-link {{ active_sidebar('invoices*') }}">
                        <i class="bi bi-receipt"></i>
                        <span>Invoice</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/royalties') }}" class="nav-link {{ active_sidebar('royalties*') }}">
                        <i class="bi bi-cash-stack"></i>
                        <span>Royalti</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('activity-logs.index') }}" class="nav-link {{ active_sidebar('activity-logs*') }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Activity Log</span>
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a href="{{ url('/reports') }}" class="nav-link {{ active_sidebar('reports*') }}">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/calculator') }}" class="nav-link {{ active_sidebar('calculator*') }}">
                        <i class="bi bi-calculator"></i>
                        <span>Royalty Calculator</span>
                    </a>
                </li>
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ active_sidebar('users*') }}">
                        <i class="bi bi-people-fill"></i>
                        <span>User Management</span>
                    </a>
                </li>
                @endif
            </ul>
        </nav>
    </aside>
    <!-- /#sidebar-wrapper -->

    <!-- Page Content Wrapper -->
    <div id="page-content-wrapper">
        <!-- White Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-secondary-custom d-lg-none" id="menu-toggle" aria-label="Toggle Sidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h5 class="navbar-brand-title">@yield('page-title', 'Dashboard Monitoring')</h5>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <!-- Search Box Component with Helper Dropdown Popup -->
                <x-search-box placeholder="Cari data..." name="global_search" class="d-none d-md-flex" />

                <!-- Notification Dropdown Component -->
                @if(Auth::check() && Auth::user()->isAdmin())
                <x-notification-dropdown />
                @endif

                <!-- User Profile Dropdown Component -->
                <x-profile-dropdown />
            </div>
        </header>

        <!-- Main Content Body -->
        <main class="main-content">
            <!-- Dynamic Section Content -->
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="footer-custom mt-auto">
            <div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between">
                <div>
                    <strong class="text-dark">Royalti App</strong> &copy; 2026. Sistem Monitoring Royalti Pencipta Karya Lagu.
                </div>
                <div class="mt-2 mt-md-0">
                    <x-status-badge status="active" label="v1.1 Enterprise" />
                </div>
            </div>
        </footer>
    </div>
    <!-- /#page-content-wrapper -->
</div>

<!-- Reusable Toast Notification System Component -->
<x-toast />

<!-- Local Bootstrap 5.3 JS Bundle -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<!-- Local Chart.js -->
<script src="{{ asset('js/chart.umd.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Fade out page loader overlay smoothly
        const pageLoader = document.getElementById("page-loader");
        if (pageLoader) {
            setTimeout(function() {
                pageLoader.classList.add("fade-out");
            }, 200);
        }

        // Handle link navigation smooth loader display
        document.querySelectorAll('a:not([href^="#"]):not([href^="javascript"]):not([target="_blank"])').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                if (pageLoader) {
                    pageLoader.classList.remove("fade-out");
                }
            });
        });

        // Mobile Sidebar Toggle & Backdrop
        const menuToggle = document.getElementById("menu-toggle");
        const wrapper = document.getElementById("wrapper");
        const backdrop = document.getElementById("sidebar-backdrop");

        function toggleSidebar(e) {
            if (e) e.preventDefault();
            if (wrapper) wrapper.classList.toggle("toggled");
        }

        if (menuToggle) {
            menuToggle.addEventListener("click", toggleSidebar);
        }

        if (backdrop) {
            backdrop.addEventListener("click", toggleSidebar);
        }
    });
</script>

@stack('scripts')
</body>
</html>
