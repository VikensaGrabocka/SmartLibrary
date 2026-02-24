<?php
    header('Content-Type: application/json');
    require_once '../database.php';
    require_once '../functions/readerFunctions.php';

    session_start();
    $action = $_GET['action'] ?? '';

    //Based on the action parameter, the appropriate function will be called and the result as JSON will be returned
    switch($action){
        case('getReaders'):
            if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //only the librarian can see all the readers
                echo json_encode(getReaders($pdo));
            }
            break;
        case('searchReader'):
            if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //only the librarian can search for readers
                $searchTerm = $_GET['search'];
                echo json_encode(searchReader($pdo, $searchTerm));
            }
            break;
        case('getNumReaders'):
            if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //only the librarian can see the number of readers
                echo json_encode(getNumReaders($pdo));
            }
            break;
        default:
            echo json_encode(["success" => false, "error" => "Invalid action"]);

    }
?>
        
