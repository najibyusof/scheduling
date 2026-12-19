<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · Class Scheduling System</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="icon" type="image/png" href="{{ asset('images/scheduling_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="hope-auth">
    <div class="hope-auth-shell">
        <section class="hope-auth-visual">
            <a href="{{ route('welcome') }}" class="hope-auth-visual-brand">
                <span class="hope-auth-logo">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                </span>
                <strong>Class Scheduling System</strong>
            </a>
            <div class="hope-auth-visual-copy">
                <span class="hope-auth-eyebrow">@yield('visual-eyebrow', 'Smart timetable workspace')</span>
                <h1>@hasSection('visual-heading')
                    @yield('visual-heading')
                @else
                    Plan smarter.<br>Teach better.
                @endif</h1>
                <p>@yield('visual-copy', 'Bring classes, rooms, lecturers and academic calendars into one clear, organised workspace.')</p>
                <ul>
                    <li><i class="fa fa-check"></i> Conflict-aware timetable planning</li>
                    <li><i class="fa fa-check"></i> Role-based access for every team</li>
                    <li><i class="fa fa-check"></i> Ready-to-share timetable reports</li>
                </ul>
            </div>
            <div class="hope-auth-shape hope-auth-shape-one"></div>
            <div class="hope-auth-shape hope-auth-shape-two"></div>
        </section>

        <section class="hope-auth-panel">
            <div class="hope-auth-card">
                <a href="{{ route('welcome') }}" class="hope-auth-mobile-brand">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                    <span>Class Scheduling System</span>
                </a>
                @yield('card')
                <p class="hope-auth-copyright">© {{ date('Y') }} Class Scheduling System. All rights reserved.</p>
            </div>
        </section>
    </div>
</body>
</html>
