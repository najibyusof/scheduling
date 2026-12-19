<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Class Scheduling System</title>
    <meta name="description" content="Plan classes, rooms, lecturers and academic calendars in one clear timetable workspace.">
    <link rel="icon" type="image/png" href="{{ asset('images/scheduling_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="hope-landing">
    <header class="hope-landing-nav">
        <div class="hope-landing-nav-inner">
            <a href="{{ route('welcome') }}" class="hope-landing-brand">
                <span class="hope-landing-logo">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                </span>
                <span class="hope-landing-brand-text">
                    <strong>Class Scheduling System</strong>
                    <small>Smart timetable workspace</small>
                </span>
            </a>
            <nav class="hope-landing-actions" aria-label="Account">
                <a href="{{ route('register') }}" class="hope-btn hope-btn-ghost">Create account</a>
                <a href="{{ route('login') }}" class="hope-btn hope-btn-primary">Sign in <i class="fa fa-arrow-right"></i></a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hope-landing-hero">
            <div class="hope-landing-hero-copy">
                <span class="hope-landing-eyebrow">Smart timetable workspace</span>
                <h1>Plan smarter.<br><span>Teach better.</span></h1>
                <p>Bring classes, rooms, lecturers and academic calendars into one clear, organised workspace.</p>
                <div class="hope-landing-hero-actions">
                    <a href="{{ route('login') }}" class="hope-btn hope-btn-primary">Sign in to workspace <i class="fa fa-arrow-right"></i></a>
                    <a href="{{ route('register') }}" class="hope-btn hope-btn-ghost">Create an account</a>
                </div>
                <ul class="hope-landing-points">
                    <li><i class="fa fa-check"></i> Conflict-aware timetable planning</li>
                    <li><i class="fa fa-check"></i> Role-based access for every team</li>
                    <li><i class="fa fa-check"></i> Ready-to-share timetable reports</li>
                </ul>
            </div>

            <div class="hope-landing-preview" aria-hidden="true">
                <div class="hope-preview-card">
                    <div class="hope-preview-head">
                        <span>Weekly timetable</span>
                        <span class="hope-preview-pill">Live</span>
                    </div>
                    <div class="hope-preview-grid">
                        <span class="hope-preview-corner"></span>
                        <span class="hope-preview-day">Mon</span>
                        <span class="hope-preview-day">Tue</span>
                        <span class="hope-preview-day">Wed</span>
                        <span class="hope-preview-day">Thu</span>
                        <span class="hope-preview-day">Fri</span>

                        <span class="hope-preview-time">08:00</span>
                        <span class="hope-slot hope-slot-blue">CS101</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-green">Lab 2</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-purple">Math</span>

                        <span class="hope-preview-time">10:00</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-purple">SE204</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-blue">CS210</span>
                        <span class="hope-slot"></span>

                        <span class="hope-preview-time">12:00</span>
                        <span class="hope-slot hope-slot-green">Tut</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-blue">CS101</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot"></span>

                        <span class="hope-preview-time">14:00</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-blue">Net</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-green">Lab 1</span>

                        <span class="hope-preview-time">16:00</span>
                        <span class="hope-slot hope-slot-purple">AI</span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot"></span>
                        <span class="hope-slot hope-slot-green">Proj</span>
                        <span class="hope-slot"></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="hope-landing-features" aria-label="Features">
            <article class="hope-landing-feature">
                <i class="fa fa-calendar-check-o"></i>
                <h2>Clear timetable planning</h2>
                <p>Build weekly timetables and catch clashes before they reach students and lecturers.</p>
            </article>
            <article class="hope-landing-feature">
                <i class="fa fa-shield"></i>
                <h2>Role-based access</h2>
                <p>Give each team the right menus and actions for its role and campus.</p>
            </article>
            <article class="hope-landing-feature">
                <i class="fa fa-file-text-o"></i>
                <h2>Shareable reports</h2>
                <p>Export timetable and lecture hour reports in formats ready to share.</p>
            </article>
        </section>
    </main>

    <footer class="hope-landing-footer">
        © {{ date('Y') }} Class Scheduling System. All rights reserved.
    </footer>
</body>
</html>
