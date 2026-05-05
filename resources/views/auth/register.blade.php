<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ __('Register') }}</title>

  {{-- Mentor Template CSS --}}
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
  <link rel="icon" href="{{asset('main-logo.png')}}">

  <style>
    .auth-card {
      max-width: 700px; /* bigger width */
      width: 100%;
      background: var(--surface-color);
      padding: 60px; /* more padding */
      border-radius: 16px;
    }
    .auth-card h2 {
      font-family: var(--heading-font);
      font-weight: 700;
      font-size: 32px; /* bigger title */
      text-align: center;
      margin-bottom: 35px;
      color: var(--heading-color);
    }
    .form-group label {
      font-weight: 600;
      margin-bottom: 8px;
      font-size: 16px;
      color: var(--heading-color);
      display: block;
    }
    .form-control {
      width: 100%;
      padding: 16px; /* bigger inputs */
      font-size: 16px;
      border: 1px solid color-mix(in srgb, var(--default-color), transparent 80%);
      border-radius: 10px;
      transition: 0.3s;
    }
    .form-control:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 3px rgba(214, 137, 255, 0.25);
      outline: none;
    }
    .invalid-feedback {
      color: #df1529;
      font-size: 14px;
      margin-top: 6px;
    }
    .auth-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 30px;
    }
    .auth-actions a {
      color: var(--accent-color);
      font-weight: 500;
      font-size: 15px;
      text-decoration: none;
      transition: 0.3s;
    }
    .auth-actions a:hover {
      color: color-mix(in srgb, var(--accent-color), transparent 25%);
    }
    .auth-actions button {
      padding: 14px 28px; /* bigger button */
      border: none;
      border-radius: 50px;
      background: var(--accent-color);
      color: var(--contrast-color);
      font-weight: 600;
      font-size: 18px;
      transition: 0.3s;
      cursor: pointer;
    }
    .auth-actions button:hover {
      background: color-mix(in srgb, var(--accent-color), transparent 20%);
    }

    .logo-img {
  width: 80px;   /* bigger logo */
  height: 80px;
  margin-bottom: 10px;
}
  </style>
</head>
<body>

  <main class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: var(--background-color);">
    <div class="auth-card">

        <div class="text-center mb-4">
    <img src="{{ asset('template2/assets/images/logo-mini.svg') }}" 
         alt="logo" class="logo-img">
  </div>
      <h2>{{ __('Create an Account') }}</h2>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group mt-3">
          <label for="name">{{ __('Full Name') }}</label>
          <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                 value="{{ old('name') }}" required autofocus>
          @error('name')
            <span class="invalid-feedback d-block">{{ $message }}</span>
          @enderror
        </div>

        <!-- Email -->
        <div class="form-group mt-3">
          <label for="email">{{ __('Email Address') }}</label>
          <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}" required>
          @error('email')
            <span class="invalid-feedback d-block">{{ $message }}</span>
          @enderror
        </div>

        <!-- Password -->
        <div class="form-group mt-3">
          <label for="password">{{ __('Password') }}</label>
          <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                 required autocomplete="new-password">
          @error('password')
            <span class="invalid-feedback d-block">{{ $message }}</span>
          @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group mt-3">
          <label for="password_confirmation">{{ __('Confirm Password') }}</label>
          <input id="password_confirmation" type="password" name="password_confirmation"
                 class="form-control @error('password_confirmation') is-invalid @enderror"
                 required autocomplete="new-password">
          @error('password_confirmation')
            <span class="invalid-feedback d-block">{{ $message }}</span>
          @enderror
        </div>

        <!-- Terms -->
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" id="terms" required>
          <label class="form-check-label" for="terms">
            {!! __('I agree to the <a href="#">Terms and Conditions</a>') !!}
          </label>
        </div>

        <!-- Actions -->
        <div class="auth-actions mt-4">
          <a href="{{ route('login') }}">{{ __('Already registered?') }}</a>
          <button type="submit">{{ __('Register') }}</button>
        </div>
      </form>
    </div>
  </main>

  
</body>
</html>
