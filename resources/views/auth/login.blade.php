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
@endsection
