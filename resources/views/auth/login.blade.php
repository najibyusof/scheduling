<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in · Class Scheduling System</title>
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
        <section class="hope-auth-visual" aria-hidden="true">
            <div class="hope-auth-visual-brand">
                <span class="hope-auth-logo">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                </span>
                <strong>Class Scheduling System</strong>
            </div>
            <div class="hope-auth-visual-copy">
                <span class="hope-auth-eyebrow">Smart timetable workspace</span>
                <h1>Plan smarter.<br>Teach better.</h1>
                <p>Bring classes, rooms, lecturers and academic calendars into one clear, organised workspace.</p>
                <ul>
                    <li><i class="fa fa-check"></i> Conflict-aware timetable planning</li>
                    <li><i class="fa fa-check"></i> Role-based access for every team</li>
                    <li><i class="fa fa-check"></i> Ready-to-share timetable reports</li>
                </ul>
            </div>
            <div class="hope-auth-visual-foot">Class Scheduling System</div>
            <div class="hope-auth-shape hope-auth-shape-one"></div>
            <div class="hope-auth-shape hope-auth-shape-two"></div>
        </section>

        <section class="hope-auth-panel">
            <div class="hope-auth-card">
                <div class="hope-auth-mobile-brand">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                    <span>Class Scheduling System</span>
                </div>
                <span class="hope-auth-kicker">Sign in</span>
                <h2>Welcome back</h2>
                <p class="hope-auth-subtitle">Enter your credentials to continue to your workspace.</p>

                @if (session('message'))
                    <div class="alert alert-danger hope-auth-alert">
                        <i class="fa fa-exclamation-circle"></i>
                        <span>{{ session('message') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="hope-auth-form">
                    @csrf
                    <div class="form-group">
                        <label for="username">Username or email</label>
                        <div class="hope-input-icon">
                            <i class="fa fa-user-o"></i>
                            <input id="username" type="text" class="form-control" name="username" value="{{ old('username') }}" placeholder="Enter your username" required autofocus>
                        </div>
                        @if ($errors->has('username'))
                            <span class="hope-field-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('username') }}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="hope-input-icon">
                            <i class="fa fa-lock"></i>
                            <input type="password" required id="password" name="password" class="form-control" placeholder="Enter your password">
                        </div>
                    </div>
                    <div class="hope-auth-row">
                        <span class="hope-auth-hint"><i class="fa fa-shield"></i> Secure access</span>
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary hope-auth-submit">
                        Sign in <i class="fa fa-arrow-right"></i>
                    </button>
                </form>
                <p class="hope-auth-copyright">© {{ date('Y') }} Class Scheduling System. All rights reserved.</p>
            </div>
        </section>
    </div>
</body>
</html>
