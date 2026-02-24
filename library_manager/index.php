<?php require_once 'database.php';
    $sql = 'SELECT id FROM books WHERE is_deleted = 0 ORDER BY published_date DESC LIMIT 8';
    $statement = $pdo -> query($sql);
    $ids = $statement -> fetchAll(PDO::FETCH_COLUMN);   
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Smart Library</title>
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
        <!--Bootstrap Carousel-->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
        
        <!--Bootstrap FAQ-->
        <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/faqs/faq-3/assets/css/faq-3.css">

        <!--Bootstap Carousel scripts-->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <!--Bootstap Carousel scripts-->       
        <script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!--CSS stylesheet-->
        <link rel="stylesheet" href="style/index.css">
    </head>

    <body>
        <!--Menu bar-->
        <?php require 'menu.php'; ?>
        <!--Menu bar-->

        <!--Content of the page-->
        <section id="page">
            <!--Book Carousel-->
            <div class="container mt-4">
                <h1>Top Picks</h1>
                <div id="booksCarousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                        $groups = array_chunk($ids, 4);
                        $isActive = true;

                        foreach ($groups as $group):
                        ?>
                            <div class="carousel-item <?= $isActive ? 'active' : '' ?>">
                                <div class="row">
                                    <?php foreach ($group as $id): ?>
                                        <div class="col-md-3">
                                            <a href = "book.php?id=<?php echo $id ?>">
                                                <img src="images/books/<?= $id ?>.jpg"
                                                class="img-fluid book-cover"
                                                onerror="this.src='images/books/default.jpg'">
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php
                            $isActive = false;
                        endforeach;
                        ?>
                    </div>
               
                    <!--Control arrows-->
                    <a class="carousel-control-prev" href="#booksCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    </a>

                    <a class="carousel-control-next" href="#booksCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    </a>
                    <!--Control arrows-->
                </div>
            </div>
            <!--Book Carousel-->
    
            <!--Cards Information Section-->
            <section id="features">
                <h1>Why Choose Our Library</h1>
                <div class="row">
                    <div class="col">
                        <div class="feature">
                            <div class="description">
                                <figure>
                                    <i class="fa-regular fa-calendar-check fa-2x"></i>
                                <figure>
                                <h5>Easy Reservations</h5>
                                <p>Request books online and collect them easily.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="feature">
                            <div class="description">
                                <figure>
                                    <i class="fa-regular fa-clock fa-2x"></i>
                                </figure>
                                <h5>Real-Time Availability</h5>
                                <p>Always know if a book is available.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="feature">
                            <div class="description">
                                <figure>
                                    <i class="fa-regular fa-folder fa-2x"></i>
                                </figure>
                                <h5>Organized System</h5>
                                <p>Requests and returns are fully tracked.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="feature">
                            <div class="description">
                                <figure>
                                    <i class="fa-solid fa-lock fa-2x"></i>
                                </figure>
                                <h5>Secure Accounts</h5>
                                <p>Your data and borrowing history are protected.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="feature">
                            <div class="description">
                                <figure>
                                <i class="fa-solid fa-check fa-2x"></i>
                                </figure>
                                <h5>Trusted Systems</h5>
                                <p>Every request, loan, and return is tracked accurately.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="feature">
                            <div class="description">
                                <figure>
                                    <i class="fa-solid fa-book fa-2x"></i>
                                </figure>
                                <h5>Large Collection of Books</h5>
                                <p>You will find a variety of books in our library.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--Cards Information Section-->


            <!-- FAQ Section -->
            <section class="bsb-faq-3 py-3 py-md-5 py-xl-8">
                <div class="mb-8">
                    <div class="container">
                        <h1>Frequently Asked Questions</h1>
                        <div class="row justify-content-center">
                            <div class="col-11 col-xl-10">
                                <div class="accordion accordion-flush" id="faqAccount">
                                    <div class="accordion-item bg-transparent border-top border-bottom py-3">
                                        <h2 class="accordion-header" id="faqAccountHeading1">
                                        <button class="accordion-button collapsed bg-transparent fw-bold shadow-none """ type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse1" aria-expanded="false" aria-controls="faqAccountCollapse1">
                                         How do I create an account?
                                        </button>
                                        </h2>
                                        <div id="faqAccountCollapse1" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading1">
                                            <div class="accordion-body">
                                                <p>Click the “Login” button, then click the "Register here" link, fill in your details and create your account.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item bg-transparent border-bottom py-3">
                                        <h2 class="accordion-header" id="faqAccountHeading2">
                                        <button class="accordion-button collapsed bg-transparent fw-bold shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse2" aria-expanded="false" aria-controls="faqAccountCollapse2">
                                        How do I borrow a book?
                                        </button>
                                        </h2>
                                        <div id="faqAccountCollapse2" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading2">
                                            <div class="accordion-body">
                                                <p>Make sure you are logged in first, then select the book that you want to borrow. Select the desired period. If the book is available for the desired period, the librarian will contact you as soon as possible to confirm the reservation.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item bg-transparent border-bottom py-3">
                                        <h2 class="accordion-header" id="faqAccountHeading3">
                                        <button class="accordion-button collapsed bg-transparent fw-bold shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse3" aria-expanded="false" aria-controls="faqAccountCollapse3">
                                        How do I return a book?
                                        </button>
                                        </h2>
                                        <div id="faqAccountCollapse3" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading3">
                                            <div class="accordion-body">
                                                <p>Visit the library and give it to the librarian. The librarian will mark the book as returned.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item bg-transparent border-bottom py-3">
                                        <h2 class="accordion-header" id="faqAccountHeading4">
                                        <button class="accordion-button collapsed bg-transparent fw-bold shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse4" aria-expanded="false" aria-controls="faqAccountCollapse4">
                                        What does “Pending” status mean?
                                        </button>
                                        </h2>
                                        <div id="faqAccountCollapse4" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading4">
                                            <div class="accordion-body">
                                            <p>Your request is waiting for librarian approval. The librarian will contact you before the request is approved or denied.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item bg-transparent border-bottom py-3">
                                    <h2 class="accordion-header" id="faqAccountHeading5">
                                    <button class="accordion-button collapsed bg-transparent fw-bold shadow-none " type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse5" aria-expanded="false" aria-controls="faqAccountCollapse5">
                                    What is the difference between “Confirmed” and “Active”?
                                    </button>
                                    </h2>
                                    <div id="faqAccountCollapse5" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading5">
                                        <div class="accordion-body">
                                            <p>“Confirmed” means the librarian approved your request. “Active” means the borrowing period has started.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--FAQ section ends here-->
   
            <!--Footer Section-->
            <?php require 'footer.php'; ?>
            <!--Footer-->
        </section>
    </body>
</html>