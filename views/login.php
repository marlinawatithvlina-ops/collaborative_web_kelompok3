<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Inventori</title>
</head>
<body>
    <h2>Login Sistem Inventori</h2>
    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;">Username atau password salah!</p>
    <?php endif; ?>
    <form action="../controllers/AuthController.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit" name="login">Masuk</button>
    </form>
</body>
</html>