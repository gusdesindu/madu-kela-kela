<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Madu Kela Kela</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-brand">
            <div class="brand-mark">MK</div>
            <h1>Panel Admin</h1>
            <p>Madu Kela Kela</p>
        </div>

        <form class="login-form" action="{{ route('admin.dashboard') }}">
            <div>
                <label for="email">Email Admin</label>
                <input id="email" type="email" placeholder="admin@example.com">
            </div>
            <div>
                <label for="password">Kata Sandi</label>
                <input id="password" type="password" placeholder="Masukkan kata sandi">
            </div>
            <button class="login-submit" type="submit">Masuk ke Dashboard</button>
        </form>

        <a class="login-back" href="{{ route('home') }}">← Kembali ke website</a>
    </main>
</body>
</html>
