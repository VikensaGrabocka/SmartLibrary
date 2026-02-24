<?php   

//Function that changes the status to declined for the expired loans
function declineExpiredLoans(PDO $pdo) {
    $sql = "
        SELECT id
        FROM loans
        WHERE start_date < CURDATE()
        AND status IN ('confirmed', 'pending')
    ";
    $stmt = $pdo->query($sql);
    $expiredLoans = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!empty($expiredLoans)) {
        $placeholders = implode(',', array_fill(0, count($expiredLoans), '?'));
        $updateSql = "UPDATE loans SET status = 'declined' WHERE id IN ($placeholders)";
        $stmt = $pdo->prepare($updateSql);
        $stmt->execute($expiredLoans);
    }
}



//Function that returns all loans
function getLoans(PDO $pdo){
    declineExpiredLoans($pdo);
    $sql = "SELECT 
                    loans.id,
                    loans.user_id,
                    loans.book_id,
                    loans.start_date,
                    loans.end_date,
                    CONCAT(users.name, ' ', users.surname) AS full_name,
                    users.phone,
                    users.email,
                    books.title,
                    loans.return_date,
                    loans.status
                    FROM loans
                    JOIN users ON users.id = loans.user_id
                    JOIN books ON books.id = loans.book_id ";

    $result = $pdo->query($sql);
    $loans  = $result->fetchAll(PDO::FETCH_ASSOC);
    return $loans;
}


//Function that filters loans by status
function filterLoansByStatus (PDO $pdo, string $status) {
            $sql = "SELECT 
                    loans.id,
                    loans.user_id,
                    loans.book_id,
                    loans.start_date,
                    loans.end_date,
                    CONCAT(users.name, ' ', users.surname) AS full_name,
                    users.phone,
                    users.email,
                    books.title,
                    loans.return_date,
                    loans.status
                    FROM loans
                    JOIN users ON users.id = loans.user_id
                    JOIN books ON books.id = loans.book_id
                    WHERE loans.status = :status
                    ";
            $statement = $pdo->prepare($sql);
            $statement->bindParam(':status', $status, PDO::PARAM_STR);
            $statement->execute();
            $filteredResults = $statement->fetchAll(PDO::FETCH_ASSOC);
            return $filteredResults;

    }

    //Function that updates loan status
    function updateLoanStatus(PDO $pdo, int $id, string $status){
        if($status == 'completed'){
            $sql = "UPDATE  loans SET status= :status, return_date = CURRENT_DATE WHERE id= :id ";
        }else{
            $sql = "UPDATE  loans SET status= :status WHERE id= :id";
        }
    
        $statement = $pdo->prepare($sql);
        $statement->bindParam(':status', $status, PDO::PARAM_STR);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        return  $statement-> execute();

    }

    //Get Today's Scheduled Returns
    function getTodaysReturns(PDO $pdo){
        $sql = "SELECT 
                        loans.id,
                        loans.user_id,
                        loans.book_id,
                        loans.start_date,
                        loans.end_date,
                        CONCAT(users.name, ' ', users.surname) AS full_name,
                        users.phone,
                        users.email,
                        books.title
                        FROM loans
                        JOIN users ON users.id = loans.user_id
                        JOIN books ON books.id = loans.book_id
                        WHERE loans.end_date = CURRENT_DATE AND loans.status = 'active'
                        ";
        $result = $pdo->query($sql);
        $loans  = $result->fetchAll(PDO::FETCH_ASSOC);
        return $loans;
    }



    //Function that returns Today’s Scheduled Borrowings
    function getTodaysBorrowings(PDO $pdo){
        $sql = "SELECT 
                    loans.id,
                    loans.user_id,
                    loans.book_id,
                    loans.start_date,
                    loans.end_date,
                    CONCAT(users.name, ' ', users.surname) AS full_name,
                    users.phone,
                    users.email,
                    books.title
                    FROM loans
                    JOIN users ON users.id = loans.user_id
                    JOIN books ON books.id = loans.book_id
                    WHERE loans.start_date = CURRENT_DATE AND loans.status = 'confirmed'
                    ";
        $result = $pdo->query($sql);
        $loans  = $result->fetchAll(PDO::FETCH_ASSOC);
        return $loans;
    }
    

    //Function that returns Overdue Borrowings 
    function getOverdueBorrowings(PDO $pdo){
        $sql = "SELECT 
                    loans.id,
                    loans.user_id,
                    loans.book_id,
                    loans.start_date,
                    loans.end_date,
                    CONCAT(users.name, ' ', users.surname) AS full_name,
                    users.phone,
                    users.email,
                    books.title
                    FROM loans
                    JOIN users ON users.id = loans.user_id
                    JOIN books ON books.id = loans.book_id
                    WHERE loans.end_date < CURRENT_DATE AND loans.status = 'active'
                    ";
        $result = $pdo->query($sql);
        $loans  = $result->fetchAll(PDO::FETCH_ASSOC);
        return $loans;
    }
    

     //Function that returns the number of pending requests
    function getNumOfPendingRequests(PDO $pdo){
        $sql = "SELECT COUNT(*) AS pendingRequests FROM loans WHERE status = 'pending'";
        $result = $pdo->query($sql);
        $row = $result->fetch(PDO::FETCH_ASSOC);    
        $pendingNum = (int)$row['pendingRequests'];
        return $pendingNum;
    }



     //Get pending requests
    function getPendingRequests(PDO $pdo){
        return filterLoansByStatus($pdo, "pending");
    }


    //Get active requests
    function getActiveRequests(PDO $pdo){
        $results = filterLoansByStatus($pdo,"active");
        return $results;
    }

    //Get completed requests
    function getCompletedRequests(PDO $pdo){
        return filterLoansByStatus($pdo,"completed");
    }

    //Get confirmed requests
    function getConfirmedRequests(PDO $pdo){
        return filterLoansByStatus($pdo,"confirmed");
    }

    //Get declined requests
    function getDeclinedRequests(PDO $pdo){
        return filterLoansByStatus($pdo,"declined");
    }

    //Function to get the number of active requests for one reader
    function getNumActiveRequests(PDO $pdo, $id){
        $sql = "SELECT COUNT(*) AS activeRequests FROM loans WHERE  user_id = ? AND status = 'active'";
        $statement = $pdo->prepare($sql);
        $statement -> execute([$id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);    
        $activeNum = (int)$row['activeRequests'];
        return $activeNum;
    }
   
     //Function to get the total number of books borrowed for one reader
    function getNumBorrowedBooks(PDO $pdo, $id){
        $sql = "SELECT COUNT(*) AS borrowedBooks FROM loans WHERE  user_id = ? AND (status = 'active' OR status = 'completed')";
        $statement = $pdo->prepare($sql);
        $statement -> execute([$id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);    
        $number = (int)$row['borrowedBooks'];
        return $number;
    }

    //Function to get the next due date for a particular reader
    function getNextDueDate(PDO $pdo, $id){
        $sql = "SELECT end_date FROM loans WHERE  user_id = ? AND status = 'active' AND end_date >= CURDATE()
                ORDER BY end_date ASC 
                LIMIT 1
                ";
        $statement = $pdo->prepare($sql);
        $statement -> execute([$id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);    
        return $row['end_date'] ?? null;
    }

    //Function to get recent requests for a particular reader
    function getRecentRequests(PDO $pdo, $id){
        $sql = "SELECT loans.id , books.title, start_date, end_date, status FROM loans 
                JOIN books ON loans.book_id = books.id
                WHERE  user_id = ? AND 
                (status = 'active' OR status = 'pending' OR status = 'confirmed')
                ";
        $statement = $pdo->prepare($sql);
        $statement -> execute([$id]);
        $requests = $statement->fetchAll(PDO::FETCH_ASSOC);    
        return $requests; 
    }

    //Function to get borrowing history for a particular reader
    function getBorrowingHistory(PDO $pdo, $id){
        $sql = "SELECT loans.id , books.title, start_date, end_date , return_date, status FROM loans 
                JOIN books ON loans.book_id = books.id
                WHERE  user_id = ? AND 
                (status = 'completed' OR status = 'decline')
                ";
        $statement = $pdo->prepare($sql);
        $statement -> execute([$id]);
        $requests = $statement->fetchAll(PDO::FETCH_ASSOC);    
        return $requests; 
    }

    //Function that filters loans by status for a particular user
    function filterLoansByStatusUser (PDO $pdo, string $status, $id) {
            $sql = "SELECT 
                    loans.id,
                    books.title,
                    loans.start_date,
                    loans.end_date,
                    loans.return_date,
                    loans.status
                    FROM loans
                    JOIN users ON users.id = loans.user_id
                    JOIN books ON books.id = loans.book_id
                    WHERE loans.status = :status AND user_id = :id
                    ";
            $statement = $pdo->prepare($sql);
            $statement->bindParam(':status', $status, PDO::PARAM_STR);
            $statement->bindParam(':id', $id, PDO::PARAM_INT);
            $statement->execute();
            $filteredResults = $statement->fetchAll(PDO::FETCH_ASSOC);
            return $filteredResults;

    }

    //Function that filters  active loans for a particular user
    function getUserActiveRequests(PDO $pdo, $id){
        return filterLoansByStatusUser($pdo, "active", $id);
    }
   
    //Function that filters  completed loans for a particular user
    function getUserCompletedRequests(PDO $pdo, $id){
        return filterLoansByStatusUser($pdo, "completed", $id,);
    }

    //Function that filters  pending loans for a particular user
    function getUserPendingRequests(PDO $pdo, $id){
        return filterLoansByStatusUser($pdo, "pending" , $id,);
    }


    //Function that filters confirmed loans for a particular user
    function getUserConfirmedRequests(PDO $pdo, $id){
        return filterLoansByStatusUser($pdo, "confirmed", $id,);
    }

    //Function that filters  declined loans for a particular user
    function getUserDeclinedRequests(PDO $pdo, $id){
        return filterLoansByStatusUser($pdo, "declined",  $id,);
    }

    //Function used to request a book
    function requestBook(PDO $pdo, $user_id, $book_id, $start_date, $end_date) {
        $error = '';
        $success = false;

        if (empty($start_date) || empty($end_date)) {
            return ['success'=>false, 'error'=>'Start and end date are required'];
        }


        $today = date('Y-m-d');

        if ($start_date < $today) {
            $error = 'Start date cannot be in the past!';
            return ['success' => false, 'error' => $error];
        }

        if ($end_date < $today) {
            $error = 'End date cannot be in the past!';
            return ['success' => false, 'error' => $error];
        }

        if ($end_date < $start_date) {
            $error = 'End date cannot be before start date!';
            return ['success' => false, 'error' => $error];
        }

       
        $stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
        $stmt->execute([$book_id]);
        $bookData = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$bookData) {
            $error = 'This book does not exist';
            return ['success' => false, 'error' => $error];
        }

        $sql = "SELECT COUNT(id) AS numOverlapping
                FROM loans
                WHERE book_id = ?
                AND start_date <= ?
                AND end_date >= ?
                AND status IN ('active','confirmed','pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$book_id, $end_date, $start_date]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        $numOverlapping = (int) $data['numOverlapping'];

        if (($bookData['number_of_copies'] - $numOverlapping) <= 0) {
            $error = 'The book is not available for the desired period!';
            return ['success' => false, 'error' => $error];
        }

        $sql = "INSERT INTO loans (user_id, book_id, start_date, end_date) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([$user_id, $book_id, $start_date, $end_date]);
        return ['success' => $success, 'error' => $error];
    }

?>

    
