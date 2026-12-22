@extends('layouts.auth')

@section('title', 'Sign in')

@section('card')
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
            <i class="fa fa-user"></i>
            <input id="username" type="text" class="form-control{{ $errors->has('username') ? ' is-invalid' : '' }}" name="username" value="{{ old('username') }}" placeholder="Enter your username" required autofocus>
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
<p class="hope-auth-switch">New to the system? <a href="{{ route('register') }}">Create an account</a></p>

@if (app()->environment('local'))
<div class="hope-auth-demo">
    <div class="hope-auth-demo-head">
        <span class="hope-auth-demo-title"><i class="fa fa-flask"></i> Local test accounts</span>
        <span class="hope-auth-demo-note">Click a role to fill the form. Password for all: <strong>password</strong>.</span>
    </div>
    <div class="hope-auth-demo-list">
        @php
            $demoAccounts = [
                ['role' => 'Administrator', 'db_role' => 'Admin', 'email' => 'admin@scheduling.test'],
                ['role' => 'HEA Administrator', 'db_role' => 'HEA Administrator', 'email' => 'heaadmin1@scheduling.test'],
                ['role' => 'AR Campus', 'db_role' => 'AR Campus', 'email' => 'arcampus1@scheduling.test'],
                ['role' => 'AR Faculty', 'db_role' => 'AR Faculty', 'email' => 'arfaculty1@scheduling.test'],
                ['role' => 'Timetable Committee', 'db_role' => 'Timetable Committee', 'email' => 'ttcommittee1@scheduling.test'],
                ['role' => 'Guest', 'db_role' => 'Guest', 'email' => 'guest1@scheduling.test'],
            ];

            $demoEmails = array_map(function ($email) { return strtolower($email); }, array_column($demoAccounts, 'email'));
            $demoUsers = \App\User::whereIn('email', array_column($demoAccounts, 'email'))
                ->with('roles')
                ->get()
                ->keyBy(function ($user) { return strtolower((string) $user->email); });
            $demoDbRoles = \Spatie\Permission\Models\Role::whereIn('name', array_column($demoAccounts, 'db_role'))
                ->get()
                ->keyBy('name');

            $problemRoles = [];
            foreach ($demoAccounts as $index => $account) {
                $issues = [];
                $user = $demoUsers->get(strtolower($account['email']));
                $dbRole = $demoDbRoles->get($account['db_role']);

                if (! $user) {
                    $issues[] = 'Not in database';
                } else {
                    if (strtoupper((string) $user->isActive) !== 'Y') {
                        $issues[] = 'Account inactive';
                    }
                    if (! $dbRole) {
                        $issues[] = 'Role not found';
                    } else {
                        if (strtoupper((string) $dbRole->isActive) !== 'Y') {
                            $issues[] = 'Role inactive';
                        }
                        $hasRole = $user->roles->contains('id', $dbRole->id);
                        if (! $hasRole || (int) $user->current_role !== (int) $dbRole->id) {
                            $issues[] = 'Role mismatch';
                        }
                    }
                }

                $demoAccounts[$index]['issues'] = $issues;
                if (count($issues) > 0) {
                    $problemRoles[] = $account['role'].' ('.implode(', ', $issues).')';
                }
            }
        @endphp
        @if (count($problemRoles) > 0)
        <p class="hope-auth-demo-warn"><i class="fa fa-exclamation-triangle"></i> Test account problems: {{ implode('; ', $problemRoles) }}</p>
        @endif
        @foreach ($demoAccounts as $account)
        <button type="button" class="hope-auth-demo-btn{{ count($account['issues']) > 0 ? ' hope-auth-demo-btn-missing' : '' }}" data-email="{{ $account['email'] }}" data-password="password" @if (count($account['issues']) > 0) disabled @endif>
            <strong>{{ $account['role'] }}</strong>
            @if (count($account['issues']) === 0)
            <span>{{ $account['email'] }}</span>
            @else
            <span class="hope-auth-demo-status">{{ $account['email'] }}<br>{{ implode(' &middot; ', $account['issues']) }}</span>
            @endif
        </button>
        @endforeach
    </div>
</div>
<script>
    document.querySelectorAll('.hope-auth-demo-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var username = document.getElementById('username');
            var password = document.getElementById('password');
            username.value = button.getAttribute('data-email');
            password.value = button.getAttribute('data-password');
            username.dispatchEvent(new Event('input', { bubbles: true }));
            password.dispatchEvent(new Event('input', { bubbles: true }));
            username.focus();
        });
    });
</script>
@endif
@endsection
