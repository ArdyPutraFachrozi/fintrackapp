<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <div class="auth-shape"></div>
    <div class="auth-container">
        <h1 class="auth-title">Register</h1>

        <form action="{{ route('register.post') }}" method="POST" class="auth-form">
            @csrf
            <div class="input-group">
                <label for="name">Nama</label>
                <input id="name" name="name" type="text" placeholder="Nama lengkap" required>
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="Email" required>
            </div>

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

            <button class="btn btn-primary" type="submit">Register</button>

            <div class="register-link">
                <a href="{{ route('login') }}">Login disini</a>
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
