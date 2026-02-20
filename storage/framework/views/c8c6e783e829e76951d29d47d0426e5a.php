<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HRSoft</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <style>
        /* General Reset */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-card { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .login-card img { display: block; margin: 0 auto 20px; width: 180px; height: 80px; }
        .login-card h2 { text-align: center; font-size: 24px; margin-bottom: 5px; color: #1f2937; }
        .login-card p { text-align: center; color: #6b7280; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; color: #374151; font-weight: bold; }
        .form-group input[type="email"], .form-group input[type="password"] {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 5px; font-size: 14px;
        }
        .form-group input[type="checkbox"] { margin-right: 8px; }
        .form-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .form-actions a { font-size: 13px; color: #4f46e5; text-decoration: none; }
        .form-actions a:hover { text-decoration: underline; }
        .btn-login { width: 100%; padding: 12px; background-color: #4f46e5; color: #fff; font-weight: bold; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .btn-login:hover { background-color: #4338ca; }
        .error-message { color: red; font-size: 13px; margin-top: 5px; }
        @media (max-width: 500px) { .login-card { padding: 30px 20px; } }
    </style>
</head>
<body>

<div class="login-card">
    <!-- Logo -->
    <img src="<?php echo e(asset('https://emp.tpipaygroup.com/images/image.png')); ?>" alt="HRSoft Logo">

    <h2>Welcome Back</h2>
    <p>Sign in to your account</p>

    <!-- Session Status -->
    <?php if(session('status')): ?>
        <div class="error-message"><?php echo e(session('status')); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error-message"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error-message"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-actions">
            <label>
                <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>> Remember me
            </label>
            <a href="<?php echo e(route('password.request')); ?>">Forgot your password?</a>
        </div>

        <button type="submit" class="btn-login">Log in</button>
    </form>
</div>

</body>
</html>
<?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/auth/login.blade.php ENDPATH**/ ?>