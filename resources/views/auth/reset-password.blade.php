<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{asset('main-logo.png')}}">

  <title>{{ __('Reset Password') }}</title>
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

    input[type="email"], input[type="password"] {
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

    <h2>{{ __('Reset Password') }}</h2>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.store') }}">
      @csrf

      <!-- Password Reset Token -->
      <input type="hidden" name="token" value="{{ $request->route('token') }}">

      <!-- Email -->
      <div class="form-group">
        <label for="email">{{ __('Email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">{{ __('Password') }}</label>
        <input id="password" type="password" name="password" required autocomplete="new-password">
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
      </div>

      <!-- Confirm Password -->
      <div class="form-group">
        <label for="password_confirmation">{{ __('Confirm Password') }}</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
      </div>

      <button type="submit">{{ __('Reset Password') }}</button>
    </form>
  </div>
</body>
</html>
