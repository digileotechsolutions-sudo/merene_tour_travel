<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | Merene Tour and Travel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { margin: 0; padding: 24px; background: #faf6ee; color: #102c46; font: 1rem/1.5 "Poppins", Arial, sans-serif; }
    main { max-width: 420px; margin: 10vh auto; padding: 28px; border-radius: 16px; background: white; }
    label { display: block; margin: 14px 0 5px; font-weight: 600; }
    input, button { box-sizing: border-box; width: 100%; padding: 11px; font: inherit; }
    button { margin-top: 20px; border: 0; border-radius: 6px; background: #102c46; color: white; cursor: pointer; }
    .error { color: #8e2c20; }
    a { color: #102c46; }
  </style>
</head>
<body>
  <main>
    <p><a href="/">Merene Tour and Travel</a></p>
    <h1>Administrator login</h1>
    <form method="post" action="{{ route('login.store') }}">
      @csrf
      <label for="email">Email address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
      @error('email') <p class="error" role="alert">{{ $message }}</p> @enderror
      <label for="password">Password</label>
      <input id="password" type="password" name="password" autocomplete="current-password" required>
      @error('password') <p class="error" role="alert">{{ $message }}</p> @enderror
      <button type="submit">Sign in</button>
    </form>
  </main>
</body>
</html>
