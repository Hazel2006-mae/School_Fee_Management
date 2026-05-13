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
    
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; font-family: 'Inter', sans-serif;">
    <div style="width: 100%; max-width: 450px; padding: 2rem;">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <img src="{{ asset('images/logo.png') }}" alt="USJ-R Logo" style="height: 100px; width: auto; margin-bottom: 1.5rem; filter: drop-shadow(0 0 15px rgba(255,255,255,0.1));">
            <h1 style="color: white; font-size: 1.75rem; font-weight: 800; margin: 0; letter-spacing: -0.025em;">USJ-R School Fee System</h1>
            <p style="color: #94a3b8; margin-top: 0.5rem; font-weight: 500;">Please sign in to continue</p>
        </div>

        <div style="background: white; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
            @yield('content')
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <p style="color: #64748b; font-size: 0.875rem;">&copy; 2026 USJ-R School Fee Collection System</p>
        </div>
    </div>
</body>
</html>
