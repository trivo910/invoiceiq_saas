@extends('superadmin.layout')
@section('title', 'Choose a new super-admin password')
@section('content')
<section class="sa-panel" style="max-width:480px;margin:40px auto">
    <h1>Choose a new super-admin password</h1>
    <p>Use at least 12 characters.</p>
    <form method="post" action="{{ route('superadmin.password.update') }}" class="sa-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label>Platform account email<input type="email" name="email" autocomplete="username" value="{{ old('email', $email) }}" required></label>
        <label>New password<input type="password" name="password" autocomplete="new-password" required minlength="12"></label>
        <label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="12"></label>
        <button class="sa-button">Save password</button>
    </form>
    <p><a href="{{ route('superadmin.password.request') }}">Request a new reset link</a></p>
</section>
@endsection
