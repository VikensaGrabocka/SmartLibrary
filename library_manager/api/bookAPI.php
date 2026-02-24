<?php
    header('Content-Type: application/json');
    require_once  '../database.php';
    require_once '../functions/bookFunctions.php';

    session_start();
    //Based on the action parameter, the appropriate function will be called and the result as JSON will be returned
    $action = $_GET['action'] ?? $_POST['action'] ?? "";

    switch($action){
        case('getBooks'):
            echo json_encode(getAllBooks($pdo));
            break;
        case('getNumAvailableBooks'):
            if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){ // Only the librarian can see the number of available books
                echo json_encode(getNumAvailableBooks($pdo));
            } 
            break;
        case('getNumBorrowedBooks'):
             if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){ // Only the librarian can see the number of borrowed books
                 echo json_encode(getNumBorrowedBooks($pdo));
             }
            break;
        case('getDeletedBooks'):
            if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){   //Only the librarian can see the deleted books
                echo json_encode(getDeletedBooks($pdo));
            }
            break;
        case('searchBook'):
            $searchTerm = $_GET['search'];
            echo json_encode(searchBook($pdo, $searchTerm));
            break;
        case('addBook'):
            if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){ // Only the librarian can add a book
                $title = trim($_POST['title']);
                $author = trim($_POST['author']);
                $isbn = trim($_POST['isbn']);
                $published_date = $_POST['pub_date'];
                $category = trim($_POST['category']);
                $description = trim($_POST['description']);
                $number_of_copies = intval($_POST['copies']);
                echo json_encode(addBook($pdo, $title, $author, $isbn, $published_date, $category, $description, $number_of_copies ));
            }
            break;
        case('updateBook'):
            if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){    // Only the librarian can update a book
                $id = trim($_POST['id']);
                $title = trim($_POST['title']);
                $author = trim($_POST['author']);
                $isbn = trim($_POST['isbn']);
                $published_date = $_POST['pub_date'];
                $category = trim($_POST['category']);
                $description = trim($_POST['description']);
                $number_of_copies = intval($_POST['copies']);
                echo json_encode(updateBook($pdo, $id, $title, $author, $isbn, $published_date, $category, $description, $number_of_copies));
            }
            break;
        case('deleteBook'):
            if(isset($_SESSION['role']) && $_SESSION['role'] === 'librarian'){ // Only the librarian can delete a book
                $id = trim($_POST['id']);
                echo json_encode(deleteBook($pdo, $id));
            }
            break;
        default:
            echo json_encode(["success" => false, "error" => "Invalid action"]);
            break;

    }
?>