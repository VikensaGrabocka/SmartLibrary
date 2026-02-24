<?php
include_once 'checkSession.php';
?>

<!DOCTYPE html>
<html> 
    <head>
        <meta charset="UTF-8">
        <!-- Stylesheet -->
        <link rel="stylesheet" href="style/reader.css">
        <!-- JavaScript -->
        <script src="js/reader.js" defer> </script>
        <script src = "js/settings.js" defer> </script>
        <title>Reader Dashboard</title> 
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    </head>
    <body>
        <!--Side Menu -->
        <nav>
            <a href="index.php" class="logo">
                <img src="images/logo.png">
                <span class="text" id = "fullname"></span>
            </a>
            <ul class="side-menu upper">
                <li class="active">
                    <a href="#home">
                        <i class="fa-solid fa-house-user"></i>
                        <span class="text">Home</span>
                    </a>
                </li>
                <li>
                    <a href="#recent_section">
                        <i class="fa-solid fa-bell"></i>
                        <span class="text">Recent Requests</span>
                    </a>
                </li>
                <li>
                    <a href="#borrowing_section">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span class="text">Borrowing History</span>
                    </a>
                </li>
                <li>
                    <a href="#reviews_section">
                        <i class="fa-solid fa-comments"></i>
                        <span class="text">Reviews</span>
                    </a>
                </li>
                <li>
                    <a href="books.php">
                        <i class="fa-solid fa-bell"></i>
                        <span class="text">Request a Book</span>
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
                    <i class="fa-solid fa-bookmark"></i>
                    <span class="text">
                        <h3 id="numActiveBorrowings"></h3>
                        <p>Active Borrowings</p>
                    </span>
                </li>
                <li>
                    <i class="fa-solid fa-book-open"></i>
                    <span class="text">
                        <h3 id= "numBooksBorrowed"></h3>
                        <p>Books Borrowed</p>
                    </span>
                </li>
                <li>
                    <i class="fa-solid fa-calendar"></i>
                    <span class="text">
                        <h3 id = "nextDueDate"></h3>
                        <p>Next Due Date</p>
                    </span>
                </li>
            </ul>
        </section>
        <!--Information Cards-->
        <!--Home Content-->

        <!--Recent Requests content-->
        <section id="recent_section">
            <div id="header">
                <h1>Recent &nbsp; Requests</h1>
                <p><button class = "status active" id="active_btn">Active</button>
                <button class = "status pending" id="pending_btn"> Pending</button>
                <button class = "status confirmed" id="confirmed_btn"> Confirmed</button></p>
            </div>
            
            <div id ="recent_requests_tb">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Book Title</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="recentTbody">
                    </tbody>
                </table>
            </div>
        </section>
        <!--Recent Requests content-->


        <!--Borrowing History content-->
        <section id="borrowing_section">
            <div id="header">
                <h1>Borrowing &nbsp; History</h1>
                <p><button id="completed_btn" class = "status completed">Completed</button>
                <button id="declined_btn" class = "status decline"> Declined</button></p>
            </div>
            
            <div id ="history_tb">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Book Title</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id = 'historyTbody'>
                        <tr>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        <!--Borrowing History content-->

        <!--Reviews' section content-->
        <section id="reviews_section">
            <h1>Reviews</h1>
            
            <div id ="reviews_tb">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Book Title</th>
                            <th>Review</th>
                            <th>Rating</th>
                            <th>Review Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id= "reviewTable">
                    </tbody>
                </table>
            </div>
        </section>
        <!--Reviews' section content-->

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
                        <input type="password" id="password" name="password" >
                    </div>
                    <div class = "info">
                        <label for="new_password"> New Password:</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
                    </div>
                    <div class = "info">
                        <label for="confirm_password"> Confirm New Password:</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                    </div>

                    <button type="submit" id="settingsSubmit">Save Changes</button>
                </form>
            </div>
        </section>
        <!--Settings Section-->
    
    


    <!--Modal that appears when the reader wants to write or modify a comment-->
    <div id="modalOverlay" class="modal-overlay hidden">
            <div class="modal">
                <h2 id = "modalTitle"></h2>
                <form id="reviewForm">
                    <div>
                        <input type="hidden" name="action" id="action">
                        <input type="hidden" name="id" id="id" >
                    </div>
                
                    <div id="field">
                        <label>Title</label>
                        <input type="text" id="title" name="title" disabled>
                    </div>

                    <div>
                        <label>Review</label>
                        <input type="text" id="review" name="review" required>
                    </div>

                    <div>
                        <label> Rating </label>
                        <input type="number" id="rating" name="rating" min = 1 max = 5 required>
                    </div>

                    <div class="modal-actions">
                        <button type="button" id="closeModalBtn">Cancel</button>
                        <button type="submit" id="submitBtn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    <!--Modal that appears when a book is edited-->

    </body>
</html>