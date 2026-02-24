<?php require_once 'database.php';
    session_start();
                
    $isLoggedIn = isset($_SESSION['user_id']);
    $id = isset($_GET['id']) ? $_GET['id'] : '';
            
    $sql = "SELECT * FROM books WHERE id = ?";
    $statement = $pdo -> prepare($sql);
    $statement -> execute([$id]);
    $book = $statement -> fetch(PDO :: FETCH_ASSOC);
    $title = $book['title'];

    $sql = "SELECT users.name, users.surname, comments.comment_text, comments.comment_date
            FROM comments JOIN  users ON comments.user_id = users.id WHERE book_id = ? 
            ORDER BY comments.comment_date  LIMIT 5
            ";
    $statement = $pdo -> prepare($sql);
    $statement -> execute([$id]);
    $comments = $statement -> fetchAll(PDO :: FETCH_ASSOC);

?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Books</title>
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
        <!--CSS stylesheet link-->
        <link rel="stylesheet" href="style/book.css">   
        <!--JavaScript link-->
        <script>
            window.isLoggedIn = <?= $isLoggedIn ? 'true' : 'false' ?>;
            window.bookTitle = <?= json_encode($title) ?>;
        </script>
        <script src="js/book.js"></script>
    </head>

    <body>
        <!--Menu bar-->
        <?php require_once 'menu.php'; ?>
        <!--Menu bar-->
        
        <!--Content of the page-->
        <section id="page">
           <div id="content">
                <section id="description_section">
                    <h1>Description</h1>
                    
                    <div id="book_data">
                        <figure>
                            <img src="<?php echo 'images/books/' . $id . '.jpg'; ?>"  onerror="this.src='images/books/default.jpg'">
                            <div class="btn" id="requestBtn">
                                <a href="#"> Request</a>
                            </div>
                        </figure>
                        <table>
                            <tr>
                                <th>Title</th>
                                <td><?php echo $book['title'] ?></td>
                            </tr>
                            <tr>
                                <th>Author</th>
                                <td><?php echo $book['author'] ?></td>
                            </tr>
                            <tr>
                                <th>ISBN</th>
                                <td><?php echo $book['isbn'] ?></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td><?php echo $book['category'] ?></td>
                            </tr>
                            <tr>
                                <th>Published Date</th>
                                <td><?php echo $book['published_date'] ?></td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td><?php echo $book['description'] ?></td>
                            </tr>
                        </table>
                    </div>
                </section>

                <section id="reviews_section">
                    <h1>Reviews</h1>

                    <div id="reviews">
                            <?php 
                            if(count($comments)==0){
                                echo "<p>There are no reviews for this book</p>";
                            }else{
                                foreach($comments AS $comment){
                                echo '<div class="review">';
                                echo '<h5>' . $comment['name'] .' '. $comment['surname'] . '</h5>';
                                echo '<p class="date_content"> Reviewed in <span class="date">' .$comment['comment_date'] .'</span></p>';
                                echo '<p>' . $comment['comment_text'] . '</p>';
                                echo '</div>';
                                }
                            }  
                            ?>
                    </div>  
                </section>
           </div>

           <!--Footer Section-->
            <?php require 'footer.php'; ?>
           <!--Footer-->
        </section>
        <!--Content of the page-->

        <!--Request Book Modal-->
        <div id="modalOverlay" class="modal-overlay hidden">
            <div class="modal" id="modalElement">
                <h2>Request Book</h2>
                <form id="requestBookForm" method = "post">
                    <input type="hidden" name="action" id= "action" value="insertRequest">
                    <input type="hidden" name="bookId" id= "id" value="<?php echo $id ?>">
                    <div id="field">
                        <label>Book Title</label>
                        <input type="text" name="book" id= "title" disabled>
                    </div>

                    <div>
                        <label>Start Date</label>
                        <input type="date" name="start_date" required>
                    </div>

                    <div>
                        <label> End Date </label>
                        <input type="date" name="end_date" required>
                    </div>

                    <div class="modal-actions">
                        <button type="button" id="closeModalBtn">Cancel</button>
                        <button type="submit" id="submitBtn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
        <!--Request Book modal-->
        
    </body>
</html>
        