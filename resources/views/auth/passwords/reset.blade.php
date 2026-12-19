@extends('layouts.auth')

@section('title', 'Choose a new password')
@section('visual-eyebrow', 'Account recovery')
@section('visual-heading')
    Choose a new password.<br>Get back to planning.
@endsection
@section('visual-copy', 'Set a new password for your account and sign in again to continue to your workspace.')

@section('card')
<span class="hope-auth-kicker">Password recovery</span>
<h2>Choose a new password</h2>
<p class="hope-auth-subtitle">Enter your email address and your new password.</p>

@if ($errors->has('email') && !old('email'))
    <div class="alert alert-danger hope-auth-alert">
        <i class="fa fa-exclamation-circle"></i>
        <span>{{ $errors->first('email') }}</span>
    </div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="hope-auth-form">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="form-group">
        <label for="email">Email address</label>
        <div class="hope-input-icon">
            <i class="fa fa-envelope-o"></i>
            <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email ?? old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        @if ($errors->has('email') && old('email'))
            <span class="hope-field-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('email') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="password">New password</label>
        <div class="hope-input-icon">
            <i class="fa fa-lock"></i>
            <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Enter a new password" required>
        </div>
        @if ($errors->has('password'))
            <span class="hope-field-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('password') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="password-confirm">Confirm password</label>
        <div class="hope-input-icon">
            <i class="fa fa-lock"></i>
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Repeat your new password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-primary hope-auth-submit">
        Reset password <i class="fa fa-check"></i>
    </button>
</form>
<p class="hope-auth-switch"><a href="{{ route('login') }}"><i class="fa fa-arrow-left"></i> Back to sign in</a></p>
@endsection
