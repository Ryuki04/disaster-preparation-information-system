<?php
include("header.php");
include("conn/config.php");

session_start();

$userEmail = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

if ($userEmail) {
    $userSql = "SELECT * FROM users WHERE email = ?";
    $stmt = $con->prepare($userSql);
    $stmt->bind_param('s', $userEmail);
    $stmt->execute();
    $userResult = $stmt->get_result();
    if ($userResult->num_rows > 0) {
        $user = $userResult->fetch_assoc();
        $username = $user['username'];
        $user_id = $user["user_id"];
        $email = $user['email'];
        $password = $user["password"];
    }
    $stmt->close();
}


if (!isset($_SESSION['original_username']) || !isset($_SESSION['original_password'])) {
    $_SESSION['original_username'] = $username;
    $_SESSION['original_password'] = $password;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancel'])) {
    
        $username = $_SESSION['original_username'];
        $password = $_SESSION['original_password'];
    } else {
        $new_name = $_POST['newusername'];
        $newpassword = $_POST['newpassword'];

        $update_sql = "UPDATE users SET username = ?, password = ? WHERE user_id = ?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param('ssi', $new_name, $newpassword, $user_id);

        if ($update_stmt->execute()) {
           
            $_SESSION['original_username'] = $new_name;
            $_SESSION['original_password'] = $newpassword;
            header("Location: profile.php");
            exit(); 
        } else {
            echo "Error updating record: " . $con->error;
        }
        $update_stmt->close();
    }
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        body {
            font-family:'Times New Roman', Times, serif ;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom right, #ffffcc 0%, #b2b25f 100%);
        }

        .container {
            width: 400px;
            height: 350px;
            margin: 50px auto;
            margin-top: -20px;
            padding: 20px;
            background: linear-gradient(to bottom right, #a9f368 0%, #b2b25f 100%);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #600060;
            text-align: center;
            font-size: 30px;
        }

        p {
            margin: 10px 0;
            color: #333;
            font-size: 20px;
            font-weight: bold;
            text-align: justify;
            font-family:'Times New Roman', Times, serif ;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            color: #600060;
            font-weight: bold;
            font-size: 20px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
        }

        button {
            width: 50%;
            padding: 10px;
            align-items: center;
            background: linear-gradient(to bottom right, #d7d756 0%, #72722d 100%);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            margin-left: 80px;
            font-weight: bold;
            font-size: 16px;
        }

        button:hover {
            background-color: #800080;
        }

        #editProfile {
            display: none;
        }
        .l{
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div id="viewProfile">
        <h2>Profile</h2>
        <p>Username: <span id="displayUsername"><?php echo htmlspecialchars($username); ?></span></p>
        <p>Email: <?php echo htmlspecialchars($email); ?></p><br><br>
        <button onclick="showEditForm()">Edit Profile</button>
        <button type="submit"><a href="UserLogOut.php" class="l">Log Out</a></button>
    </div>

    <div id="editProfile" style="display:none;">
        <h2>Edit Profile</h2>
        <form action="profile.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="newusername" <?php echo htmlspecialchars($username); ?>">
            <br>
            <label for="password">New Password:</label>
            <input type="password" id="password" name="newpassword" minlength="8" maxlength="10" value="<?php echo htmlspecialchars($password); ?>">
            <br>
            <button type="submit">Update Profile</button>
            <button type="submit" name="cancel">Cancel</button>
        </form>
    </div>
</div>

<script>
    function showEditForm() {
        document.getElementById("viewProfile").style.display = "none";
        document.getElementById("editProfile").style.display = "block";
    }

    function hideEditForm() {
        document.getElementById("viewProfile").style.display = "block";
        document.getElementById("editProfile").style.display = "none";
    }
</script>

</body>
</html>
