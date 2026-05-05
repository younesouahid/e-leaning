<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{asset('main-logo.png')}}">
  <title>{{ __('Login') }}</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }

    .auth-card {
      background: #fff;
      padding: 3rem 2rem;
      border-radius: 16px;
      width: 420px;
      max-width: 95%;
      text-align: center;
    }

    .auth-card h2 {
      margin-bottom: 1.5rem;
      font-size: 1.8rem;
      font-weight: bold;
      color: #4B5563;
    }

    .form-group {
      text-align: left;
      margin-bottom: 1.25rem;
    }

    label {
      font-weight: 600;
      font-size: 0.9rem;
      color: #374151;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      margin-top: 0.25rem;
      transition: all 0.3s;
    }

    input:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(214, 137, 255, 0.5);
      border-color: #D689FF;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.9rem;
      color: #4B5563;
      margin-bottom: 1rem;
    }

    .auth-card a {
      font-size: 0.9rem;
      color: #D689FF;
      text-decoration: none;
      transition: color 0.3s;
    }

    .auth-card a:hover {
      color: #B36FD1;
    }

    button {
      width: 100%;
      padding: 0.9rem;
      background-color: #D689FF;
      border: none;
      border-radius: 10px;
      color: white;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s, transform 0.1s;
    }

    button:hover {
      background-color: #B36FD1;
      transform: scale(1.02);
    }

    .logo-img {
      width: 80px;
      height: 80px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="auth-card">
    <!-- Logo -->
    <div class="text-center">
      <img src="{{ asset('template2/assets/images/logo-mini.svg') }}" 
           alt="logo" class="logo-img">
    </div>

    <h2>{{ __('Welcome Back') }}</h2>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <!-- Email -->
      <div class="form-group">
        <label for="email">{{ __('Email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">{{ __('Password') }}</label>
        <input id="password" type="password" name="password" required>
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
      </div>

      <!-- Remember Me -->
      <div class="remember-me">
        <input id="remember_me" type="checkbox" name="remember" style="accent-color: #D689FF;">
        <label for="remember_me">{{ __('Remember me') }}</label>
      </div>

      <!-- Forgot Password -->
      @if (Route::has('password.request'))
        <div class="text-right mb-4">
          <a href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
        </div>
      @endif

      <!-- Submit -->
      <button type="submit">{{ __('Log in') }}</button>
    </form>
  </div>
</body>
</html>
