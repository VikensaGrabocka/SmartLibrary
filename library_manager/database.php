<?php

define('DBCONNSTRING', 'mysql:host=localhost;dbname=library_manager');
define('DBUSER', 'root');
define('DBPASS', '');

try{
    $pdo = new PDO(DBCONNSTRING, DBUSER, DBPASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    die($e->getMessage());
}

?>


