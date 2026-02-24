<?php
header('Content-Type: application/json');
require_once '../database.php'; 
require_once '../functions/settingsFunctions.php';

session_start();
$id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "";
$action = $_GET['action'] ?? '';

// Based on the action parameter, the appropriate function will be called and the result as JSON will be returned
switch($action){
    case('getLoggedInUserData'):
        if(isset($_SESSION['user_id'])){  //This action shoud be performed only if the user is logged in
            echo json_encode(getLoggedInUserData($pdo, $id));
        };
        break; 
    case('updateData'):
        if(isset($_SESSION['user_id'])){
            $phone = trim($_POST['phone']);
            $email = trim($_POST['email']);
            $newPass = $_POST['new_password'];
            $currentPass = $_POST['password'];

            if(empty($phone) || empty($email)){
                echo json_encode(["success" => false,
                                   "message" => "Email and phone should not be empty"]);
                exit;
            }
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                echo json_encode(["success" => false,
                                   "message" => "Email format is not valid"]);
                exit;
            }
            echo json_encode((updateUserData($pdo,$id, $email, $phone, $newPass, $currentPass)));
        }
        break;
    case('getLoggedInUserID'):
        echo json_encode(["id" => $id]);
        break;
    
    default:
        echo json_encode(["success" => false, "message" => "Invalid action"]);
        break;
}

?>