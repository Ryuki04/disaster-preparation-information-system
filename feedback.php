<?php

include ('conn/config.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $feedback = $_POST['feedback'];
    
    
    $user_email = $_SESSION['user_email'];
    
    
    $sql = "SELECT user_id FROM users WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    
    $sql = "INSERT INTO feedback (user_id, feedback_text) VALUES (?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("is",$user_id, $feedback);
    $stmt->execute();
    header("Location: home.php");
    exit();

    $stmt->close();
    $con->close();
}
?>