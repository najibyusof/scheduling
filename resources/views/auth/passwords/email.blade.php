@extends('layouts.auth')

@section('title', 'Reset password')
@section('visual-eyebrow', 'Account recovery')
@section('visual-heading')
    Forgot your password?<br>We can help.
@endsection
@section('visual-copy', 'Enter your email address and we will send you a secure link to choose a new password.')

@section('card')
<span class="hope-auth-kicker">Password recovery</span>
<h2>Reset password</h2>
<p class="hope-auth-subtitle">Enter your email address to receive a password reset link.</p>

@if (session('status'))
    <div class="alert alert-success hope-auth-success">
        <i class="fa fa-check-circle"></i>
        <span>{{ session('status') }}</span>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="hope-auth-form">
    @csrf
    <div class="form-group">
        <label for="email">Email address</label>
        <div class="hope-input-icon">
            <i class="fa fa-envelope-o"></i>
            <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        @if ($errors->has('email'))
            <span class="hope-field-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('email') }}</span>
        @endif
    </div>
    <button type="submit" class="btn btn-primary hope-auth-submit">
        Send reset link <i class="fa fa-paper-plane"></i>
    </button>
</form>
<p class="hope-auth-switch"><a href="{{ route('login') }}"><i class="fa fa-arrow-left"></i> Back to sign in</a></p>
@endsection
