<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem POS</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <p>Masukkan username dan password melakukan akses dashboard</p>
        
        <?php if (!empty($data['error'])): ?>
            <div class="error-message">
                <?= $data['error'] ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="../../index.php?url=auth/login">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
</body>
</html>
