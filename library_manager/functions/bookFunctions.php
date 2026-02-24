<?php

//Function that returns all books
function getAllBooks(PDO $pdo){
    $sql = "SELECT * FROM books WHERE is_deleted = 0";
    $result = $pdo->query($sql);
    $books = $result->fetchAll(PDO::FETCH_ASSOC);
    return $books;
}

//Function that returns the number of borrowed books
function getNumBorrowedBooks(PDO $pdo){
    $sql = "SELECT COUNT(book_id) AS borrowedBooks FROM loans WHERE status = 'ACTIVE'";
    $result = $pdo->query($sql);
    $row = $result->fetch(PDO::FETCH_ASSOC);
    $borrowedBooks = (int)$row['borrowedBooks'];
    return $borrowedBooks;
}
   

//Function that returns the number of available books
function getNumAvailableBooks(PDO $pdo){
    $sql = "SELECT SUM(number_of_copies) AS totalBooks FROM books";
    $result = $pdo->query($sql);
    $row = $result->fetch(PDO::FETCH_ASSOC);
    $totalBooks = (int)$row['totalBooks'];
    $sql = "SELECT SUM(number_of_copies) AS deletedBooks FROM books  WHERE is_deleted = 1";
    $result = $pdo->query($sql);
    $row = $result->fetch(PDO::FETCH_ASSOC);
    $deletedBooks = (int)$row['deletedBooks'];
    $borrowedBooks = getNumBorrowedBooks($pdo);
    $availableBooks = $totalBooks - $deletedBooks - $borrowedBooks;
    return $availableBooks;
}


//Function that perform the search for a book
function searchBook(PDO $pdo, $searchTerm){
    $searchTerm = '%' . $searchTerm . '%';
    $sql = "SELECT * FROM books
            WHERE id LIKE ? 
            OR title LIKE ? 
            OR category LIKE ? 
            OR author LIKE ? 
            OR isbn LIKE ?";

    $result = $pdo->prepare($sql);
    $result->execute([$searchTerm,$searchTerm,$searchTerm,$searchTerm,$searchTerm]);
    $books =  $result->fetchAll(PDO::FETCH_ASSOC);
    return $books;
}


//Function that performs input validation
function inputValidation(PDO $pdo, $title, $author, $isbn, $published_date, $category, $description, $number_of_copies, $id = ''){
    $errors = [];
    if (!$title) $errors[] = "Title is required.";
    if (!$author) $errors[] = "Author is required.";
    if (!$published_date || strtotime($published_date) > time()) $errors[] = "Invalid published date.";
    if ($number_of_copies < 1) $errors[] = "Number of copies must be at least 1.";
    if (!$category) $errors[] = "Category is required.";
    if (!$description) $errors[] = "Description is required.";

    if($id === ''){
        $sql = "SELECT COUNT(id) AS numSame FROM books WHERE isbn = ? ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$isbn]);
    }else{
        $sql = "SELECT COUNT(id) AS numSame FROM books WHERE isbn = ? AND id != ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$isbn, $id]);
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $num = (int) $result['numSame'];
    if ($num > 0) $errors[] = "ISBN already exists for another book.";

    if (!empty($errors)) {
        return['success' => false, 'errors' => $errors];
    }
}



//Function that is used to add a book
function addBook(PDO $pdo, $title, $author, $isbn, $published_date, $category, $description, $number_of_copies ){
    inputValidation($pdo, $title, $author, $isbn, $published_date, $category, $description, $number_of_copies, '');
    $sql = "INSERT INTO books (title, author, isbn, published_date, category, description, number_of_copies) VALUES (?,?,?,?,?,?,?) ";
    $statement = $pdo->prepare($sql);
    $sucess = $statement->execute([$title, $author, $isbn, $published_date, $category, $description, $number_of_copies]);
    return [
        'success' => $sucess
    ];      

}


//Function that is used to update a book
function updateBook(PDO $pdo, $id, $title, $author, $isbn, $published_date, $category, $description, $number_of_copies){
    inputValidation($pdo, $title, $author, $isbn, $published_date, $category, $description, $number_of_copies, $id);
    $sql = "UPDATE books SET title=?, author=?, isbn=?, published_date=?, category=?, description=?, number_of_copies=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([$title, $author, $isbn, $published_date, $category, $description, $number_of_copies, $id]);
    return [
        'success' => $success,
    ];  
}

//Function that deletes a book
function deleteBook(PDO $pdo, $id){
    $sql = "SELECT COUNT(id) AS numActiveConfirmed FROM loans WHERE book_id = ?
            AND status IN ('active', 'confirmed', 'pending') ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $statement = $stmt->fetch(PDO::FETCH_ASSOC);
    $num = (int)$statement['numActiveConfirmed'];

    $error = "";
    $success = false;

    if($num > 0){
        $error = "You cannot delete this book. There are active, confirmed or pending requests associated with this book!";
         return [
        'success' => $success,
        'error' => $error
        ];  
    }
 
    $sql = "UPDATE books SET is_deleted = 1 WHERE id=? ";
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([$id]);
     return [
        'success' => $success,
    ];  

}

//Function that returns deleted books
function getDeletedBooks(PDO $pdo){
    $sql = "SELECT * FROM books WHERE is_deleted = 1";
    $result = $pdo->query($sql);
    $books = $result->fetchAll(PDO::FETCH_ASSOC);
    return $books;
}

?>
