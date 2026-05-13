<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'School Fee Collection System')</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

    {{-- Top Header --}}
    <header class="top-header">
        <div class="logo-container">
            <img src="{{ asset('images/logo.png') }}" alt="USJ-R Logo">
            <span class="system-title">USJ-R School Fee System</span>
        </div>
        <div style="margin-left: auto; display: flex; align-items: center; gap: 1.5rem;">
            <div style="text-align: right;">
                <div style="font-weight: 700; font-size: 0.875rem; text-transform: capitalize;">{{ Auth::user()->role }}</div>
                <div style="font-size: 0.75rem; opacity: 0.8;">{{ Auth::user()->name }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-outline" style="padding: 0.5rem; border-color: rgba(255,255,255,0.2); background: transparent; color: white;">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </header>

    <div class="app-container">
        {{-- Sidebar --}}
        <aside class="sidebar">
            <nav>
                <a href="{{ route('dashboard') }}" class="nav-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('students.index') }}" class="nav-item {{ Request::routeIs('students.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Students</span>
                </a>

                <a href="{{ route('payments.index') }}" class="nav-item {{ Request::routeIs('payments.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i>
                    <span>Payments</span>
                </a>
                <a href="{{ route('balances.index') }}" class="nav-item {{ Request::routeIs('balances.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card-2-back"></i>
                    <span>Balances</span>
                </a>

                @if(Auth::user()->role === 'admin')
                <div style="padding: 1.5rem 1.5rem 0.5rem; font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">
                    Accounting Head
                </div>
                <a href="{{ route('fees.index') }}" class="nav-item {{ Request::routeIs('fees.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Fee Structure</span>
                </a>
                <a href="{{ route('reports.index') }}" class="nav-item {{ Request::routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Reports</span>
                </a>
                
                <div style="padding: 1.5rem 1.5rem 0.5rem; font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">
                    Administration
                </div>
                <a href="{{ route('users.index') }}" class="nav-item {{ Request::routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>User Management</span>
                </a>
                @endif
            </nav>
        </aside>

        {{-- Main Content --}}
        <main class="main-content">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="badge badge-success" style="display: block; margin-bottom: 1.5rem; padding: 1rem;">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
