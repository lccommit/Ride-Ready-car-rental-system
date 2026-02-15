<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login or Sign Up</title>
    <link rel="stylesheet" href="styles/index.css">
    <link rel="stylesheet" href="styles/login.css"> </head>
    <script src="script/signup.js"></script>
<body>

    <header>  
        <div class="logo"><img src="icons/logo.png" width="50px" height="50px"> RideReady Car Rental System</div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="#">Car details</a></li>
                <li><a href="faq.html">FAQ</a></li>
                <li><a href="about_us.html">About us</a></li>
                <li><a href="#">Contact us</a></li>
                <li><a href="blog.html">Blog</a></li>
            </ul>
        </nav>
        <div class="login-section">
            <a href="login.php">
                <button class="btn">Log in</button>
            </a>
        </div>
    </header>

    <main>
        <div class="container">
            <h1>Login or Sign Up</h1>
            <div class="form-container">
                <div class="login-form">
                    <h2>Login</h2>
                    <form id="login-form" method="post" action="signin.php">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required><br>

                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required><br>

                        
                        <button type="submit" class="signin_btn" id="signin_btn">Sign in</button>
                        
                        <a href="reset_password.html">Forgot Password</a>
                    </form>
                </div>

                <div class="signup-form">
                    <h2>Sign Up</h2>
                    <form id="signup-form" method="post" action="signup.php">
                        <label for="username1">Username</label>
                        <input type="text" id="username1" name="username1" required><br>

                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required><br>

                        <label for="password1">Password</label>
                        <input type="password" id="password1" name="password1" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required><br>

                        <label for="re_password">Re-enter Password</label>
                        <input type="password" id="re_password" name="re_password" required><br>

                        <p id="message"></p><br>

                        <div class="remember-me">
                            <label for="confirm">I confirm that this information is correct</label>
                            <input type="checkbox" id="confirm" name="confirm" required><br>
                        </div>

                        <button type="submit" class="signup_btn" id="signup_btn" name="submit" onclick="checkPassword()">Sign up</button>
                    </form>
                </div>
            </div>
        </div>
    </main>


</body>
</html>