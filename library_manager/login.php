<?php
session_start();
require_once 'database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        $error = "Invalid username or password";
    } else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];

        if (!empty($_SESSION['redirect_after_login'])) {
            $redirect = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
        } 
        else {
            if ($user['role'] === 'librarian') {
                $redirect = 'librarian.php';
            } else {
                $redirect = 'reader.php';
            }
        }
        header("Location: $redirect");
        exit;
    }
}
?>



<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="style/login.css">
    </head>
    <body>
        <header>
            <?php require 'menu.php'; ?>
    </header>
        <div id="page">
            <section id="content">
                <h2>Login</h2>
                <form id = "loginForm" method = "post" action = "login.php" class="login-form">
                    <label for = "username">Username</label>
                    <input type="text" id="username" name="username" required>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    <button type="submit" class="btn">Login</button>
                    <?php if($error){
                        echo '<p>' . $error . '</p>';
                    }else{
                        echo '<p>Don\'t have an account? <a href="register.php">Register here</a></p>';
                    }
                    ?>
                </form>
            </section>
        <footer>
            <?php require 'footer.php'; ?>
        </footer>
        </div>
    </body>
</html>