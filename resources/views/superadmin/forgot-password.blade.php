@extends('superadmin.layout')
@section('title', 'Reset super-admin password')
@section('content')
<section class="sa-panel" style="max-width:480px;margin:40px auto">
    <h1>Reset your super-admin password</h1>
    <form method="post" action="{{ route('superadmin.password.email') }}" class="sa-form">
        @csrf
        <label>Platform account email<input type="email" name="email" autocomplete="email" value="{{ old('email') }}" required></label>
        <button class="sa-button">Send reset link</button>
    </form>
    <p><a href="{{ route('superadmin.login') }}">Back to sign in</a></p>
</section>
@endsection
