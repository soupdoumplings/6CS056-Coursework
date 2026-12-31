@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <div class="auth-form">
        <p class="kicker"><span class="rule"></span> Welcome back</p>
        <h1 class="auth-heading">Your space<br>for <em>art.</em></h1>
        <p class="auth-description">Sign in to continue collecting and curating.</p>

        <form action="{{ route('login.store') }}" method="POST" class="auth-fields">
            @csrf
            <div class="auth-field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" value="{{ is_string(old('email')) ? old('email') : '' }}" required autofocus placeholder="you@example.com" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="auth-error" id="email-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="auth-field">
                <label for="password">Password</label>
                <div class="auth-password">
                    <input id="password" name="password" type="password" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button type="button" data-password-toggle="password" aria-controls="password" aria-pressed="false" hidden>Show</button>
                </div>
                @error('password')
                    <p class="auth-error" id="password-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <label class="auth-remember" for="remember">
                <input type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                Remember me
            </label>
            <button type="submit" class="auth-submit">Sign in <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">New to AUREA? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
@endsection
