<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Books</title>
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
        <!--CSS stylesheet link-->
        <link rel="stylesheet" href="style/books.css">   
        <script src = "js/books.js"></script>
    </head>

    <body>
        <!--Menu bar-->
        <?php require_once 'menu.php'; ?>
             
        <!--Content of the page-->
        <section id="page">
           <div id="content">
                <!--Search Bar-->
                <header
                    <form id = 'searchBook'>
                        <div class="form-input">
                            <input type="search" id = 'searchterm' placeholder="Search...">
                            <button type="submit" id="submitBtn" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </form>
                </header>
                <!--Search Bar-->

                <!--Books Grid-->
                <div class="books-grid" id = "books">
                </div>  
            </div>
                <!--Books Grid-->

            <!--Footer Section-->
            <?php require 'footer.php'; ?>
            <!--Footer-->
          
         </section>  
    </body>
</html>
        