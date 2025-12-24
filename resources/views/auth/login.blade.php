<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <div class="auth-shape"></div>
    <div class="auth-container">
        <h1 class="auth-title">Login</h1>

        @if(session('status'))
            <div class="flash flash-success">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="flash flash-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="auth-form">
            @csrf
            <div class="input-group">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" placeholder="Username" required>
            </div>

            <div class="input-group">
                <label for="password">Sandi</label>
                <div class="password-wrapper">
                    <input id="password" name="password" type="password" placeholder="Sandi" required>
                    <button type="button" class="eye" aria-label="toggle password" onclick="togglePassword()"></button>
                </div>
            </div>

            <button class="btn btn-primary" type="submit">Login</button>

            <div class="register-link">
                <a href="{{ route('register') }}">Register disini</a>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(){
        const p = document.getElementById('password');
        if(p.type === 'password') p.type = 'text'; else p.type = 'password';
    }
</script>
</body>
</html>