<?php

//Function that returns all comments
function getComments(PDO $pdo){
    $sql = "SELECT comments.id, books.title, users.name, users.surname, comments.comment_text, comments.comment_date, comments.rating
            FROM comments JOIN users ON comments.user_id = users.id
            JOIN books ON books.id = comments.book_id";
    $result = $pdo->query($sql);
    $comments  = $result->fetchAll(PDO::FETCH_ASSOC);
    return $comments;
}


//Function that is used to delete a comment
function deleteComment(PDO $pdo, $id){
    $sql = "DELETE FROM comments WHERE id = ?";
    $result = $pdo->prepare($sql);
    $success = $result->execute([$id]);
    return ['success' => $success];
}

//Function that allows the logged in reader to write a review
function writeReview(PDO $pdo, $user_id, $request_id, $review, $rating){
    $sql = "SELECT book_id FROM loans WHERE id = ?";
    $statement = $pdo -> prepare($sql);
    $statement -> execute([$request_id ]);
    $row = $statement-> fetch(PDO:: FETCH_ASSOC);
   
    if (!$row) {
        return ["success" => false, "error" => "Request not found"];
    }

    if($rating > 5 || $rating < 0){
        return ["success" => false, "error" => "Rating should be between 0 and 5!"];
    }

    $book_id = (int) $row['book_id'];
    $sql = "INSERT INTO comments (user_id, book_id, comment_text, rating)
            VALUES (?,?,?, ?)";
    $statement = $pdo -> prepare($sql);
    $success = $statement -> execute([$user_id, $book_id, $review, $rating]);
    return ["success" => $success];
}

//Function that returns the reviews of a specific user
function getUserReviews(PDO $pdo, $user_id){
    $sql = "SELECT comments.id, books.title, comments.comment_text, comments.rating, comments.comment_date 
            FROM comments JOIN books on comments.book_id = books.id
            WHERE comments.user_id = ?";
    $statement = $pdo -> prepare($sql);
    $statement -> execute([$user_id ]);
    $comments = $statement-> fetchAll(PDO:: FETCH_ASSOC);
    return $comments;
}

//Function that updates a reader's comment
function updateComment(PDO $pdo, $id, $review, $rating, $user_id){
    $sql = "UPDATE comments SET comment_text = ? , rating = ?
            WHERE comments.id = ? AND comments.user_id = ?";
    $statement = $pdo -> prepare($sql);
    $success = $statement -> execute([$review, $rating, $id, $user_id ]);
    return [ "success" => $success];
}

//Function that allows the reader to delete a comment
function deleteUserComment(PDO $pdo, $id, $user_id){
    $sql = "DELETE FROM comments WHERE id = ? AND user_id = ?";
    $statement = $pdo -> prepare($sql);
    $success = $statement -> execute([ $id, $user_id ]);
    return [ "success" => $success];
}

?>