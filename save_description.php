<?php
include("header.php");
include("conn/config.php");

session_start();

$description = isset($_POST['description']) ? $_POST['description'] : '';
$disasterId = isset($_POST['disaster_id']) ? intval($_POST['disaster_id']) : '';
$stage = isset($_POST['stage']) ? $_POST['stage'] : '';
$lang = isset($_POST['lang']) ? $_POST['lang'] : '';

if (!empty($description) && $disasterId && $stage && $lang) {
    $userEmail = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

    if ($userEmail) {
        
        $userSql = "SELECT user_id FROM users WHERE email = ?";
        $stmt = $con->prepare($userSql);
        $stmt->bind_param('s', $userEmail);
        $stmt->execute();
        $userResult = $stmt->get_result();

        if ($userResult->num_rows > 0) {
            $user = $userResult->fetch_assoc();
            $userId = $user['user_id'];

            
            $checkSql = "SELECT * FROM usersaved WHERE user_id = ? AND disaster_id = ? AND stage = ? AND description_language = ?";
            $stmt = $con->prepare($checkSql);
            $stmt->bind_param('iiss', $userId, $disasterId, $stage, $lang);
            $stmt->execute();
            $checkResult = $stmt->get_result();

            if ($checkResult->num_rows > 0) {
              
                header("Location: disaster.php?error=already_saved");
                exit();
            } else {
               
                $insertSql = "INSERT INTO usersaved (user_id, disaster_id, stage, description_language) VALUES (?, ?, ?, ?)";
                $stmt = $con->prepare($insertSql);
                $stmt->bind_param('iiss', $userId, $disasterId, $stage, $lang);
                $stmt->execute();

                
                header("Location: disaster.php");
                exit(); 
            }
        } else {
            header("Location: disaster.php?error=user_not_found");
            exit();
        }
    } else {
        header("Location: disaster.php?error=not_logged_in");
        exit();
    }
} else {
    header("Location: disaster.php?error=invalid_data");
    exit();
}
?>
