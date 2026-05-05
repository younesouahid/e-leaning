<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{ asset('main-logo.png') }}">
  <title>{{ __('Email Verification') }}</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
      background-color: #f3f4f6;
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

    .logo-img {
      width: 80px;
      height: 80px;
      margin-bottom: 15px;
    }

    .success-text {
      font-size: 0.95rem;
      color: #16a34a; /* green */
      margin-bottom: 1.5rem;
    }

    .primary-btn {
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
      margin-bottom: 0.5rem;
    }

    .primary-btn:hover {
      background-color: #B36FD1;
      transform: scale(1.02);
    }

    .logout-btn {
      width: 100%;
      padding: 0.7rem;
      background-color: #f3f4f6;
      border: 1px solid #d1d5db;
      border-radius: 10px;
      font-size: 0.95rem;
      cursor: pointer;
      transition: background 0.3s, border-color 0.3s;
    }

    .logout-btn:hover {
      background-color: #e5e7eb;
      border-color: #bdbdbd;
    }
  </style>
</head>
<body>
  <div class="auth-card">
    <!-- Logo -->
    <img src="{{ asset('template2/assets/images/logo-mini.svg') }}" alt="logo" class="logo-img">

    <h2>{{ __('Email Verification') }}</h2>

    <div class="info-text">
      {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
      <div class="success-text">
        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
      </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
      @csrf
      <button type="submit" class="primary-btn">
        {{ __('Resend Verification Email') }}
      </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="logout-btn">
        {{ __('Log Out') }}
      </button>
    </form>
  </div>
</body>
</html>
