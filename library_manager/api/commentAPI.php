<?php
header('Content-Type: application/json');
require_once '../database.php';
require_once '../functions/commentFunctions.php';

session_start();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "";

//Based on the action parameter, the appropriate function will be called and the result as JSON will be returned
switch($action){
    case('getComments'):
        if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){ //only the librarian can see all the comments
            echo json_encode(getComments($pdo));
        }
        break;
    case('deleteComment'):
        if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){ //only the librarian can delete any comment
            $id = $_POST['id'];
            echo json_encode(deleteComment($pdo, $id));
        }
        break;
    case('addComment'):
        if(isset($_SESSION['user_id'])){ //only logged in users can add comments
            $request_id = $_POST['id'];
            $review = $_POST['review'];
            $rating = $_POST['rating'];
            echo json_encode(writeReview($pdo, $user_id, $request_id, $review, $rating));
        }
        break;
    case('getUserComments'):
        if(isset($_SESSION['user_id'])){ //only logged in users can see their comments
            echo json_encode(getUserReviews($pdo, $user_id));
        } 
        break;
    case('updateComment'):
        if(isset($_SESSION['user_id'])){ //only logged in users can update their comments
            $id = (int) $_POST['id'];
            $review = $_POST['review'];
            $rating = $_POST['rating'];
            echo json_encode(updateComment($pdo, $id, $review, $rating, $user_id));
        }
        break;
    case('readerDeleteComment'):
        if(isset($_SESSION['user_id'])){ //only logged in users can delete their comments
            $id = (int) $_POST['id'];
            echo json_encode(deleteUserComment($pdo, $id, $user_id));
        }
        break;
    default:
        echo json_encode(["success" => false, "error" => "Invalid action"]);
        break;
    
}

?>