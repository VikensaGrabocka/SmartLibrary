<?php
session_start();

if (isset($_POST['redirectURL'])){
    $_SESSION['redirect_after_login'] = $_POST['redirectURL'];
   
}

?>