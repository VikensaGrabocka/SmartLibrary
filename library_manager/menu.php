<?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>  
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style/menu.css">
    </head>
    <body>
        <nav>
            <a href="index.php">
            <img src="images/logo3.png" alt="Smart Library Logo" class="logo">
            </a>
            <div id="menuOptions">
                <a href="index.php">Home</a>
                <a href="books.php">Books</a>
                <a href="about.php">About</a>

                <?php if($isLoggedIn){
                    echo '<a href="logout.php">Logout</a>';
                }else{
                    echo '<a href="login.php">Login</a>';
                }
                ?>

            </div>
        </nav>
</body>
</html>
