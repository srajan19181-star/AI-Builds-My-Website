@extends('layouts.app')
@section('content')
<div class="auth-shell"><div class="auth-card glass"><span class="eyebrow">YOUR WORKSPACE</span><h1>Welcome back.</h1><p>Sign in to manage your business websites.</p><form method="post" action="{{ route('login') }}">@csrf<label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="primary full">Sign in ↗</button></form><p>New here? <a href="{{ route('register') }}">Create an account</a></p></div></div>
@endsection
