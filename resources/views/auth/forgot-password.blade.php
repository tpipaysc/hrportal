<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - HRSoft</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* General Reset */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body { 
            background-color: #f3f4f6; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0;
        }

        .login-card { 
            background: #fff; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
            width: 100%; 
            max-width: 420px; 
        }

        /* Logo Placeholder */
        .logo-placeholder {
            display: block;
            margin: 0 auto 20px;
            text-align: center;
            font-weight: bold;
            font-size: 28px;
            color: #4f46e5;
        }

        .login-card h2 { 
            text-align: center; 
            font-size: 22px; 
            margin-bottom: 12px; 
            color: #1f2937; 
        }

        .instruction-text { 
            font-size: 14px;
            line-height: 1.5;
            color: #6b7280; 
            margin-bottom: 25px; 
            text-align: center;
        }

        /* Formatting Laravel Component Wrappers */
        .form-group { margin-bottom: 20px; }
        
        /* Targets the Laravel Input specifically */
        input[type="email"] {
            width: 100%; 
            padding: 12px; 
            border: 1px solid #d1d5db; 
            border-radius: 6px; 
            font-size: 14px;
            margin-top: 6px;
            outline: none;
            transition: border-color 0.2s;
        }

        input[type="email"]:focus {
            border-color: #4f46e5;
            ring: 2px solid #e0e7ff;
        }

        .btn-container {
            margin-top: 24px;
        }

        /* Styling the Laravel Primary Button */
        button, .btn-login { 
            width: 100%; 
            padding: 12px; 
            background-color: #4f46e5; 
            color: #fff; 
            font-weight: 600; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 15px;
            transition: background 0.2s;
        }

        button:hover { background-color: #4338ca; }

        .back-to-login {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #4f46e5;
            text-decoration: none;
        }

        .status-message {
            background-color: #f0fdf4;
            color: #166534;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo-placeholder">HRSoft</div>
    
    <h2>Forgot Password?</h2>

    <div class="instruction-text">
        {{ __('No problem. Enter your email address and we will send you a reset link to choose a new one.') }}
    </div>

    @if (session('status'))
        <div class="status-message">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: #dc2626; font-size: 12px;" />
        </div>

        <div class="btn-container">
            <button type="submit">
                {{ __('Email Password Reset Link') }}
            </button>
        </div>
    </form>

    <a href="{{ route('login') }}" class="back-to-login">← Back to login</a>
</div>

</body>
</html>