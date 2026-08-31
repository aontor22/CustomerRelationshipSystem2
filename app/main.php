<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzyf/nwasF0nqhPay5w/91JmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQdlw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- Sign-Up Form -->
    <form method="post" action="add_user.php">
        <div class="container signup-container">
            <h2>Admin Sign Up</h2>
            <div class="inputBox">
                <input type="text" name="username" required="required">
                <i class="fa-regular fa-user"></i>
                <span>Username</span>
            </div>
            <div class="inputBox">
                <input type="email" name="email" required="required">
                <i class="fa-regular fa-envelope"></i>
                <span>Email Address</span>
            </div>
            <div class="inputBox">
                <input type="password" name="password" required="required">
                <i class="fa-solid fa-lock"></i>
                <span>Create Password</span>
            </div>
            <div class="inputBox">
                <a href="#"><input type="submit" value="Create Account"></a>
            </div>
            <p>Already a member? <a href="#signin" class="login-link">Log in</a></p>
        </div>
    </form>

    <!-- Sign-In Form -->
    <form method="post" action="login.php">
        <div class="container signin-container" id="signin">
            <h2>Admin Sign In</h2>
            <div class="inputBox">
                <input type="text" name="username" required="required">
                <i class="fa-regular fa-user"></i>
                <span>Username</span>
            </div>
            <div class="inputBox">
                <input type="password" name="password" required="required">
                <i class="fa-solid fa-lock"></i>
                <span>Password</span>
            </div>
            <div class="inputBox">
                <input type="submit" value="Login">
            </div>
            <p>Don't have an account? <a href="#signup" class="signup-link">Create one</a></p>
        </div>
    </form>

    
    <script src="../assets/js/app.js"></script>
    <script src="https://kit.fontawesome.com/61813eadc5.js" crossorigin="anonymous"></script>
</body>
</html>