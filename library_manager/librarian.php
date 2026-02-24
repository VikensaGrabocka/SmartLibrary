<?php
include_once 'checkSession.php';
?>

<!DOCTYPE html>
<html> 
    <head>
        <meta charset="UTF-8">
        <!-- Stylesheet -->
        <link rel="stylesheet" href="style/librarian.css">
        <!-- JavaScript -->
        <script src="js/librarian.js"> </script>
        <script src="js/settings.js"> </script>
        <title>Librarian Dashboard</title> 
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    </head>
    <body>

        <!--Side Menu -->
        <nav>
            <a href="index.php" class="logo">
                <img src="images/logo.png">
                <span class="text">Librarian Dashboard</span>
            </a>
            <ul class="side-menu upper">
                <li class="active">
                    <a href="#home">
                        <i class="fa-solid fa-house-user"></i>
                        <span class="text">Home</span>
                    </a>
                </li>
                <li>
                    <a href="#request_section">
                        <i class="fa-solid fa-bell"></i>
                        <span class="text">Requests</span>
                    </a>
                </li>
                <li>
                    <a href="#readers_section">
                        <i class="fa-solid fa-user"></i>
                        <span class="text">Readers</span>
                    </a>
                </li>
                <li>
                    <a href="#books_section">
                        <i class="fa-solid fa-book"></i>
                        <span class="text">Books</span>
                    </a>
                </li>
                <li>
                    <a href="#comments_section">
                        <i class="fa-solid fa-comments"></i>
                        <span class="text">Comments</span>
                    </a>
                </li>
            </ul>
            <!--Settings and Logout-->
            <ul class ="side-menu">
                <li>
                    <a href="#settings_section">
                        <i class="fa-solid fa-gear"></i>
                        <span class="text">Settings</span>
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="text">Logout</span>
                    </a>
                </li>
            </ul>
            <!--Settings and Logout-->
        </nav>
        <!--Side Menu-->

        <!--Home-content-->
        <section id="home">
            <h1>Home</h1>

        <!--Information Cards-->
            <ul class="cards">
                <li>
                    <i class="fa-solid fa-book-open-reader"></i>
                    <span class="text">
                        <h3 id = "borrowedBooksNum" ></h3>
                        <p>Borrowed Books</p>
                    </span>
                </li>
                <li>
                    <i class="fa-solid fa-book-open"></i>
                    <span class="text">
                        <h3 id="availableBooksNum"></h3>
                        <p>Available Books</p>
                    </span>
                </li>
                <li>
                    <i class="fa-solid fa-hourglass-half"></i>
                    <span class="text">
                        <h3 id="numPendingRequests"></h3>
                        <p>Pending Requests</p>
                    </span>
                </li>
                <li>
                    <i class="fa-solid fa-users"></i>
                    <span class="text">
                        <h3 id=readersNum></h3>
                        <p>Registered Readers</p>
                    </span>
                </li>
            </ul>
        <!--Information Cards-->

        <!--Table that lists books that will be borrowed today-->
        <section id="borrowToday_tb">
            <h3>Today’s Scheduled Borrowings</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email</th>
                        <th>Book Title</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id = "todaysBorrowings">            
                </tbody>
            </table>
        </section>
        <!--Table that lists books that will be borrowed today-->

        <!--Table that lists books that will be returned today-->
        <section id="returnToday_tb">
            <h3>Today’s Scheduled Returns</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email</th>
                        <th>Book Title</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id = "todaysReturns">
                </tbody>
                </table>
        </section>
        <!--Table that lists books that will be returned today-->

        <!--Table that lists overdue borrowings-->
        <section id="overdue_tb">
            <h3>Overdue Borrowings</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email</th>
                        <th>Book Title</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody id = "overdueBorrowings">
                </tbody>
            </table>
        </section>
        <!--Table that lists overdue borrowings-->
        </section>
        <!--Home-content-->

        <!--Requests-content-->
        <section id="request_section">
            <div id="header">
                <h1>Requests</h1>
                <p><button class = "status active" id = "active_filter"> Active</button>
                <button class = "status completed" id = "completed_filter"> Completed</button>
                <button class = "status pending" id = "pending_filter"> Pending</button>
                <button class = "status decline" id = "declined_filter"> Declined</button>
                <button class = "status confirmed" id = "confirmed_filter"> Confirmed</button></p>
            </div>
            
            
            <div id ="requests_tb">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone Number</th>
                            <th>Email</th>
                            <th>Book Title</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th> Action</th>
                        </tr>
                    </thead>
                    <tbody id="requestsTbody">
                    </tbody>
                </table>
            </div>
        </section>
        <!--Requests-content-->

        <!--Section that lists readers' information-->
        <section id="readers_section">
            <div id="header">
                <h1>Readers</h1>
                <form id="searchReader">
                    <div class="form-input">
                            <input type="search" name="search" placeholder="Search..." id="searchValue">
                            <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </form>
            </div>
            
            
            <div id ="readers_tb">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone Number</th>
                            <th>Birthdate</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Registered Date</th>
                        </tr>
                    </thead>
                    <tbody id="readersContent">
                    </tbody>
                </table>
            </div>
        </section>
        <!--Section that lists readers' information-->

        <!--Section that lists books' information-->
        <section id="books_section">
            <div id="header">
                <h1>Books</h1>
                
                <div class="btn-group">
                    <button id="addBook_btn"><i class="fa-solid fa-plus"></i>Add Book</button>
                    <form id="searchBooks">
                            <div class="form-input">
                                    <input type="search" name = "query" id = "queryBooks" placeholder="Search...">
                                    <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>     
                    </form>
                </div>
            </div>
            

            <div id ="books_tb">
                <table id = "booksTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Publication</th>
                            <th>ISBN</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Copies</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="booksContent">
                    </tbody>
                </table>  
                <button id="deletedBookbtn">View Deleted Books</button>
            </div>
        </section>
        <!--Section that lists books' information-->


        <!--Section that lists comments-->
        <section id="comments_section">
            <h1>Comments</h1>
            <div id="comments_tb">
                <table id="commentsTable" >
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Book Title</th>
                            <th>Name</th>
                            <th>Comment</th>
                            <th>Date</th>
                            <th>Rating</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="commentsBody">
                    </tbody>
                </table>
            </div>
        </section>
        <!--Section that lists comments-->


        <!--Settings Section-->
        <section id="settings_section">
            <h1>Settings</h1>
            <div class="settings-form">
                <h3>Profile Settings</h3>
                <form id = "settingsForm">
                    <div class = "info">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name"  disabled>
                    </div>
                    <div class = "info">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" >
                    </div>
                    <div class = "info">
                        <label for="phone">Phone Number:</label>
                        <input type="tel" id="phone" name="phone" >
                    </div>
                    <h3>Change Password</h3>
                    <div class = "info">
                        <label for="password"> Current Password:</label>
                        <input type="password" id="password" name="password">
                    </div>
                    <div class = "info">
                        <label for="new_password"> New Password:</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
                    </div>
                    <div class = "info">
                        <label for="confirm_password"> Confirm New Password:</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                    </div>

                    <button id="updateData_btn" type="submit">Save Changes</button>
                </form>
            </div>
        </section>
        <!--Settings Section-->

        <!--Modal that appears when a book is edited or a new book is added-->
        <div id="modalOverlay" class="modal-overlay hidden">
                <div class="modal">
                    <h2 id = "modalTitle">Edit Book</h2>
                    <form id="bookForm">
                        <div>
                            <input type="hidden" name="action" id="action">
                            <input type="hidden" name="id" id="id" >
                        </div>
                    
                        <div id="field">
                            <label>Title</label>
                            <input type="text" id="title" name="title" required>
                        </div>

                        <div>
                            <label>Author</label>
                            <input type="text" id="author" name="author" required>
                        </div>

                        <div>
                            <label> Publication Date </label>
                            <input type="date" id="pub_date" name="pub_date" required>
                        </div>

                        <div>
                            <label> ISBN </label>
                            <input type="text" id="isbn" name="isbn" required>
                        </div>

                        <div>
                            <label> Category </label>
                            <input type="text" id="category" name="category" required>
                        </div>

                        <div>
                            <label> Description </label>
                            <input type="text" id="description" name="description" required>
                        </div>

                        <div>
                            <label> Copies </label>
                            <input type="number" id="copies" name="copies" required>
                        </div>

                        <div class="modal-actions">
                            <button type="button" id="closeModalBtn">Cancel</button>
                            <button type="submit" id="submitBtn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        <!--Modal that appears when a book is edited or a new book is added-->

    </body>
</html>