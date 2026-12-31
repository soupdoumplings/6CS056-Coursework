@extends('layouts.auth')

@section('title', 'Create an account')
@section('artwork', 'lilies.webp')
@section('artworkAlt', 'Water Lilies, a painting of reflections on a garden pond by Claude Monet')
@section('artworkTitle', 'Water Lilies')
@section('artworkCredit', 'Claude Monet, 1906 · Art Institute of Chicago')

@section('content')
    <div class="auth-form auth-register">
        <p class="kicker"><span class="rule"></span> Become a curator</p>
        <h1 class="auth-heading">Begin your<br><em>collection.</em></h1>
        <p class="auth-description">Create your account and make a little space for art.</p>

        <form action="{{ route('register.store') }}" method="POST" class="auth-fields">
            @csrf
            <div class="auth-field">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" autocomplete="name" value="{{ is_string(old('name')) ? old('name') : '' }}" required autofocus maxlength="120" placeholder="Your name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <p class="auth-error" id="name-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="auth-field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" value="{{ is_string(old('email')) ? old('email') : '' }}" required placeholder="you@example.com" maxlength="255" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="auth-error" id="email-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="auth-field">
                <label for="password">Password</label>
                <div class="auth-password">
                    <input id="password" name="password" type="password" autocomplete="new-password" required minlength="12" maxlength="72" aria-describedby="password-hint @error('password') password-error @enderror" @error('password') aria-invalid="true" @enderror>
                    <button type="button" data-password-toggle="password" aria-controls="password" aria-pressed="false" hidden>Show</button>
                </div>
                <p class="auth-hint" id="password-hint">Use at least 12 characters. A memorable passphrase works well.</p>
                @error('password')
                    <p class="auth-error" id="password-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="auth-field">
                <label for="password_confirmation">Confirm password</label>
                <div class="auth-password">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="12" maxlength="72">
                    <button type="button" data-password-toggle="password_confirmation" aria-controls="password_confirmation" aria-pressed="false" hidden>Show</button>
                </div>
            </div>
            <button type="submit" class="auth-submit">Create account <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    </div>
@endsection
