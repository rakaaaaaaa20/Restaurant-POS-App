<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login POS Shoto Restaurant App</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body class="login-page">

<div class="login-container">

<div class="login-card">

<h2 class="login-title">POS Shoto Restaurant App</h2>
<p class="login-subtitle">Silakan login untuk melanjutkan</p>

@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif

<form action="/login" method="POST">
@csrf

<div class="input-group">
<label>Username</label>
<input type="text" name="username" placeholder="Masukkan Username" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" placeholder="Masukkan password" required>
</div>

<button type="submit" class="login-btn">
Login
</button>

</form>

</div>

</div>

</body>
</html>