@extends('layouts.auth')

@section('title', 'Create account')
@section('visual-eyebrow', 'Join the workspace')
@section('visual-heading')
    Start planning.<br>Stay organised.
@endsection
@section('visual-copy', 'Create your account to manage classes, rooms, lecturers and academic calendars in one clear workspace.')

@section('card')
<span class="hope-auth-kicker">Registration</span>
<h2>Create account</h2>
<p class="hope-auth-subtitle">Fill in your details to set up your workspace access.</p>

<form method="POST" action="{{ route('register') }}" class="hope-auth-form">
    @csrf
    <div class="form-group">
        <label for="name">Full name</label>
        <div class="hope-input-icon">
            <i class="fa fa-user"></i>
            <input id="name" type="text" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
        </div>
        @if ($errors->has('name'))
            <span class="hope-field-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('name') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="email">Email address</label>
        <div class="hope-input-icon">
            <i class="fa fa-envelope-o"></i>
            <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
        </div>
        @if ($errors->has('email'))
            <span class="hope-field-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('email') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <div class="hope-input-icon">
            <i class="fa fa-lock"></i>
            <input id="password" type="password" class="form-control{{ $errors->has('pwd') ? ' is-invalid' : '' }}" name="pwd" placeholder="Choose a password" required>
        </div>
        @if ($errors->has('pwd'))
            <span class="hope-field-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('pwd') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="password-confirm">Confirm password</label>
        <div class="hope-input-icon">
            <i class="fa fa-lock"></i>
            <input id="password-confirm" type="password" class="form-control" name="pwd_confirmation" placeholder="Repeat your password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-primary hope-auth-submit">
        Create account <i class="fa fa-user-plus"></i>
    </button>
</form>
<p class="hope-auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
