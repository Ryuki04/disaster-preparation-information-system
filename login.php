<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loginstyle.css">
    <title>Login</title>
    <style>
        .error-message, .success-message {
            color: red;
            text-align: left; 
            font-size: 14px;
            margin-bottom: 10px;
        }
        .success-message {
            color: green;
        }
        .container {
            display: flex;
            justify-content: space-between;
        }
        .form-container {
            width: 50%;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <?php session_start(); ?>
    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="LoginCheck.php" method="post">
                <h1>Create Account</h1>
                
                <input type="text" placeholder="Name" style="background: linear-gradient(to bottom right, #ffffcc 0%, #b2b25f 100%);" name="usrname" required pattern="[A-Za-z]+" title="Name can only contain letters (A-Z, a-z).">

                <input type="email" placeholder="Email" style="background: linear-gradient(to bottom right, #ffffcc 0%, #b2b25f 100%);" name="email" required>
                <input type="password" placeholder="Password" minlength="8" maxlength="10" style="background: linear-gradient(to bottom right, #ffffcc 0%, #b2b25f 100%);" name="password" required>
                <button style="color: black; font-size: 15px;" name="btnsignup">Sign Up</button>
                <div class="error-message">
                    <?php 
                    if (isset($_SESSION['signup_error'])) {
                        echo $_SESSION['signup_error'];
                        unset($_SESSION['signup_error']); 
                    }
                    ?> 
                </div>
                <div class="success-message">
                    <?php 
                    if (isset($_SESSION['signup_success'])) {
                        echo $_SESSION['signup_success'];
                        unset($_SESSION['signup_success']); 
                    }
                    ?> 
                </div>
            </form>
        </div>
        <div class="form-container sign-in">
            <form action="LoginCheck.php" method="post">
                <h1>Sign In</h1>
                
                <input type="email" placeholder="Email" style="background: linear-gradient(to bottom right, #ffffcc 0%, #b2b25f 100%);" name="login_email" required>
                <input type="password" placeholder="Password" minlength="8" maxlength="10" style="background: linear-gradient(to bottom right, #ffffcc 0%, #b2b25f 100%);" name="login_password" required>
                <button style="color: black; font-size: 15px;" name="btnsignin">Sign In</button>
                <div class="error-message">
                    <?php 
                    if (isset($_SESSION['login_error'])) {
                        echo $_SESSION['login_error'];
                        unset($_SESSION['login_error']); 
                    }
                    ?>
                </div>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your personal details to use all of site features</p>
                    <button class="hidden" id="login" style="color: black; font-size: 15px;">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Friend!</h1>
                    <p>Register with your personal details to use all of site features</p>
                    <button class="hidden" id="register" style="color: black; font-size: 15px;">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
    <script src="loginscript.js"></script>
</body>
</html>
