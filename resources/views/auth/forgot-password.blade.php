<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{asset('main-logo.png')}}">

  <title>{{ __('Forgot Password') }}</title>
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

    .info-text {
      font-size: 0.95rem;
      color: #4B5563;
      margin-bottom: 1.5rem;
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

    input[type="email"] {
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
    <img src="{{ asset('template2/assets/images/logo-mini.svg') }}" alt="logo" class="logo-img">

    <h2>{{ __('Forgot Password') }}</h2>

    <div class="info-text">
      {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
<x-auth-session-status class="mb-4" :status="session('status')" style="color: #16a34a; font-weight: 600;" />

    <form method="POST" action="{{ route('password.email') }}">
      @csrf

      <!-- Email -->
      <div class="form-group">
        <label for="email">{{ __('Email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <button type="submit">{{ __('Email Password Reset Link') }}</button>
    </form>
  </div>
</body>
</html>
