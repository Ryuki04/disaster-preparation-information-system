<?php session_start();

if (isset($_POST["btnsignin"])) {
    checkLogin();
} elseif (isset($_POST["btnsignup"])) {
    handleSignUp();
}

function checkLogin() {
    $email = $_POST['login_email']; 
    $psw = $_POST['login_password'];
    
    include("conn/config.php");

    // Admin login check
    if ($email === 'dpis@gmail.com' && $psw === 'dpis2024') {
        $_SESSION['auth'] = true;  
        $_SESSION['admin_email'] = $email;
        $_SESSION['admin_psw'] = $psw;
        session_write_close();
        header("Location: adminadd.php");
        exit();
    }

    // User login check
    $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $psw);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['auth'] = true;  
        $_SESSION['user_email'] = $email;
        session_write_close();
        header("Location: home.php");
        exit();
    } else {
        $_SESSION['login_error'] = "Login unsuccessful! Please check your email and password.";
        header("Location: login.php");
        exit();
    }
}

function handleSignUp() {
    $usrname = $_POST['usrname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    include("conn/config.php");

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['signup_error'] = "Email already exists! Please use a different email.";
        header("Location: login.php");
        exit();
    } else {
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, 'sss', $usrname, $email, $password);
        mysqli_stmt_execute($stmt);
        
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION['signup_success'] = "Sign up successful! Please sign in.";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['signup_error'] = "Sign up unsuccessful! Please try again.";
            header("Location: login.php");
            exit();
        }
    }
}?>
