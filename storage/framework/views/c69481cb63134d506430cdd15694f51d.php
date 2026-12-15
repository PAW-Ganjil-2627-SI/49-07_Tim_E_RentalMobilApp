<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental Mobil</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f6f9;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .login-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        .login-card h2 {
            margin-bottom: 20px;
            color: #1e293b;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            background: #1e293b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .alert-error { 
            background: #fee2e2; 
            color: #b91c1c; 
            padding: 10px; 
            border-radius: 4px; 
            font-size: 14px; 
            margin-bottom: 15px; 
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Login Sistem</h2>

    <?php if($errors->any()): ?>
        <div class="alert-error">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('login.process')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo e(old('username')); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn-login">Masuk</button>
    </form>
</div>

</body>
</html><?php /**PATH C:\laragon\www\WAD_TOPA_Sistem-Informasi-Rental-Mobil_SI4907\resources\views/auth/login.blade.php ENDPATH**/ ?>