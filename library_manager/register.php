<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Register</title>
        <link rel="stylesheet" href="style/register.css">
        <script src = "js/register.js"></script>
    </head>
    <body>
        <?php require 'menu.php'; ?>
        <div id= "page"> 
            <section id="content">
                <h2>Register</h2>
                <form id = "registerForm" class="login-form">
                    <h3>Personal Information</h3>
                    <div id="grouping">
                        <label for = "firstname">First Name</label>
                        <input type="text" id="firstname" name="firstname" required>
                    </div>
                    <div id="grouping">
                        <label for="lastname">Last Name</label>
                        <input type="text" id="lastname" name="lastname" required>
                    </div>
                    <div id="grouping">
                        <label for="birthdate">Birth Date</label>
                        <input type="date" id="birthdate" name="birthdate" required>
                    </div>
                    <div id="grouping">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>

                    <h3>Address Details</h3>
                    <div id="grouping">
                        <label for="street">Street Address</label>
                        <input type="text" id="street" name="street" required>
                    </div>
                    <div id="grouping">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" required>
                    </div>

                    <h3>Account Information</h3>
                    <div id="grouping">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div id="grouping">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div id="grouping">   
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div id="grouping">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn">Register</button>
                    <p id="message">Already have an account? <a href="login.php">Login here</a></p>
                </form>   
            </section>
            <?php require 'footer.php'; ?>
        </div>
    </body>
</html>