@extends('layouts.account')

@section('title', 'Administration')

@section('content')
    <p class="kicker"><span class="rule"></span> Administration</p>
    <h1 class="account-heading">The moderation <em>desk.</em></h1>
    <p class="account-description">You are signed in with administrator access.</p>
    <div class="account-empty admin-placeholder">
        <div>
            <h2>Manage AUREA</h2>
            <p>Administrator access is protected. User management, exhibition review and moderation will be implemented after the database and exhibition workflows.</p>
            <a class="button primary" href="{{ route('home') }}">View public website <span aria-hidden="true">→</span></a>
        </div>
    </div>
@endsection
