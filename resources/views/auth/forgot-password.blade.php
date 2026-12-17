<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Reset password · InvoiceIQ</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="min-height:100vh;display:grid;place-items:center;background:var(--bg);padding:24px">
<main class="card" style="width:min(420px,100%);padding:28px">
    <h1>Reset your password</h1>
    <p>We'll email a secure reset link.</p>

    @if(session('status'))
        <div class="flash flash-success">{{ session('status') }}</div>
    @endif

    @if(session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="flash flash-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">Email address</label>
            <input class="form-control" id="email" type="email" name="email" required>
        </div>
        <button class="btn btn-primary">Send reset link</button>
    </form>
    <p><a href="{{ route('login') }}">Back to sign in</a></p>
    <p><a href="{{ route('superadmin.password.request') }}">Reset a super-admin password</a></p>
</main>
</body>
</html>
