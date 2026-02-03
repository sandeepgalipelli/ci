<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 400px; margin: 60px auto; padding: 20px; background: #fff; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        h1 { text-align: center; margin-bottom: 20px; }
        .field { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { display: inline-block; padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 3px; cursor: pointer; text-decoration: none; }
        .btn-secondary { background: #6c757d; }
        .errors { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 3px; }
        .success { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 3px; }
        .footer-link { margin-top: 10px; font-size: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Login</h1>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo site_url('login'); ?>">
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="field">
            <button type="submit" class="btn">Login</button>
        </div>
    </form>

    <div class="footer-link">
        Don't have an account? <a href="<?php echo site_url('register'); ?>">Register</a>
    </div>
</div>
</body>
</html>

