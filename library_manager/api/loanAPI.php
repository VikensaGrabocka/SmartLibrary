<?php
require '../database.php'; 
require_once "../functions/loanFunctions.php";
header('Content-Type: application/json');

session_start();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "";
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Based on the action parameter, the corresponding function will be called and the result will be returned as JSON
switch ($action) {
    case 'updateStatus':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can update the status of a loan
             $id = $_POST['id'] ?? null;
            $status = $_POST['status'] ?? null;

            if(!$id || !$status){
                echo json_encode(['success' => false, 'message' => 'Missing parameters']);
                exit;
            }
            $success = updateLoanStatus($pdo, (int)$id, $status);
            echo json_encode([
                'success' => $success,
                'id' => $id,
                'status' => $status
            ]);
        }
        break;
    case 'getLoans':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see all loans
            echo json_encode(getLoans($pdo));
        }
        break;
    case 'getTodaysReturns':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see today's returns
            echo json_encode(getTodaysReturns($pdo));
        }
        break;
    case 'getTodaysBorrowings':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see today's borrowings
            echo json_encode(getTodaysBorrowings($pdo));
        }
        break;
    case 'getOverdueBorrowings':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see overdue borrowings
            echo json_encode(getOverdueBorrowings($pdo));
        }
        break;
    case 'getPendingRequests':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see pending requests
            echo json_encode(getPendingRequests($pdo));
        }
        break;
    case 'getActiveRequests':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see active requests
            echo json_encode(getActiveRequests($pdo));
        }
        break;
    case 'getCompletedRequests':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see completed requests
            echo json_encode(getCompletedRequests($pdo));
        }
        break;
    case 'getConfirmedRequests':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see confirmed requests
            echo json_encode(getConfirmedRequests($pdo));
        }
        break;
    case 'getDeclinedRequests':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see declined requests
            echo json_encode(getDeclinedRequests($pdo));
        }
        break;
    case 'getNumPendingRequests':
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'librarian'){ //Only the librarian can see the number of pending requests
            echo json_encode(getNumOfPendingRequests($pdo));
        }
        break;
    case 'getNumActiveBorrowings':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see the number of their active borrowings
            echo json_encode(getNumActiveRequests($pdo, $user_id));
        } 
        break;
    case 'getNumBorrowedBooks':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see the number of their borrowed books
            echo json_encode(getNumBorrowedBooks($pdo, $user_id));
        }
        break;
    case 'getNextDueDate':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see the nearest due date of their borrowings
            echo json_encode(getNextDueDate($pdo, $user_id));
        }
        break;
    case 'getUserRecentRequests':
        if(isset($_SESSION['user_id'])){  //Only logged in users can see their recent requests
            echo json_encode(getRecentRequests($pdo, $user_id));
        }
        break;
    case 'getUserBorrowingHistory':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see their borrowing history
            echo json_encode(getBorrowingHistory($pdo, $user_id));
        }
        break;
    case 'getUserActiveRequests':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see their active requests
            echo json_encode(getUserActiveRequests($pdo, $user_id));
        }
        break;
    case 'getUserCompletedRequests':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see their completed requests
            echo json_encode(getUserCompletedRequests($pdo, $user_id));
        }
        break;
    case 'getUserPendingRequests':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see their pending requests
            echo json_encode(getUserPendingRequests($pdo, $user_id));
        }
        break;
    case 'getUserConfirmedRequests':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see their confirmed requests
            echo json_encode(getUserConfirmedRequests($pdo, $user_id));
        }
        break;
    case 'getUserDeclinedRequests':
        if(isset($_SESSION['user_id'])){ //Only logged in users can see their declined requests
            echo json_encode(getUserDeclinedRequests($pdo, $user_id));
        }
        break;
    case 'insertRequest':
        if(isset($_SESSION['user_id'])){  //Only logged in users can insert a request
            $bookId = $_POST['bookId'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            echo json_encode(requestBook($pdo, $user_id, $bookId, $start_date, $end_date));
        }
        break;
    default:
        echo json_encode(["success" => false, "error" => "Invalid action"]);
        break;    
}
?>