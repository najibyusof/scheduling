<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Course Registration · Class Scheduling System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/scheduling_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css'])
</head>

<body class="hope-public">
    <header class="hope-landing-nav">
        <div class="hope-landing-nav-inner">
            <a href="{{ route('welcome') }}" class="hope-landing-brand">
                <span class="hope-landing-logo">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                </span>
                <span class="hope-landing-brand-text">
                    <strong>Class Scheduling System</strong>
                    <small>Course registration</small>
                </span>
            </a>
            <nav class="hope-landing-actions" aria-label="Account">
                <a href="{{ route('welcome') }}" class="hope-btn hope-btn-ghost">Home</a>
                <a href="{{ route('login') }}" class="hope-btn hope-btn-primary">Sign in <i class="fa fa-arrow-right"></i></a>
            </nav>
        </div>
    </header>

    <main class="hope-public-main">
        <section class="hope-public-hero hope-public-narrow">
            <span class="hope-landing-eyebrow">Course registration</span>
            <h1>Dear Students,</h1>
            <p>Read these notes before you start your course registration.</p>
        </section>

        <section class="hope-public-card hope-public-narrow" aria-label="Course registration notes">
            <ul class="hope-notice-list">
                <li>
                    <i class="fa fa-check" aria-hidden="true"></i>
                    <span>Please ensure that you have read the Course Registration Manual before you perform the process of course registration to avoid mistakes.</span>
                </li>
                <li>
                    <i class="fa fa-check" aria-hidden="true"></i>
                    <span>Please ensure that you copy/print all the important dates given below to help you have a trouble-free course registration process.</span>
                </li>
                <li>
                    <i class="fa fa-check" aria-hidden="true"></i>
                    <span>Please ensure that you perform the Validation of Course Registration to avoid problems in the future.</span>
                </li>
            </ul>

            <a href="{{ route('studentview.viewTimetableInfo') }}" class="hope-btn hope-btn-primary hope-btn-lg hope-public-cta">
                Enter <i class="fa fa-arrow-right"></i>
            </a>
        </section>
    </main>

    <footer class="hope-public-footer">
        © {{ date('Y') }} Class Scheduling System. All rights reserved.
    </footer>
</body>
</html>
