<?php
include("header.php");
include("conn/config.php");

session_start();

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

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unsave'])) {
            $deleteSql = "DELETE FROM usersaved WHERE user_id = ? AND disaster_id = ? AND stage = ? AND description_language = ?";
            $stmt = $con->prepare($deleteSql);
            $stmt->bind_param('iiss', $userId, $_POST['disaster_id'], $_POST['stage'], $_POST['description_language']);
            $stmt->execute();
        }

        $savedSql = "SELECT disaster_id, stage, description_language FROM usersaved WHERE user_id = ?";
        $stmt = $con->prepare($savedSql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $savedResult = $stmt->get_result();

        $stageTranslations = [
            'en' => ['Before' => 'Before', 'During' => 'During', 'After' => 'After'],
            'mm' => ['Before' => 'မဖြစ်ခင်', 'During' => 'ဖြစ်နေစဥ်', 'After' => 'ဖြစ်ပြီးနောက်']
        ];

        if ($savedResult->num_rows > 0) {
            $currentDisasterId = null;
            $currentStage = null;

            while ($row = $savedResult->fetch_assoc()) {
                $disasterId = $row['disaster_id'];
                $stage = $row['stage'];
                $descriptionLanguage = $row['description_language'];

                $descriptionColumn = $descriptionLanguage == 'mm' ? 'description_M' : 'description_E';

                $descSql = "SELECT $descriptionColumn, disaster_name_E, disaster_name_M FROM techniques
                            JOIN disasters ON techniques.disaster_id = disasters.disaster_id 
                            WHERE techniques.disaster_id = ? AND techniques.stage = ?";
                $stmt = $con->prepare($descSql);
                $stmt->bind_param('is', $disasterId, $stage);
                $stmt->execute();
                $descResult = $stmt->get_result();

                if ($descResult->num_rows > 0) {
                    $description = '<ul style="list-style-type: circle; margin: 0; padding-left: 20px;">';
                    $disasterName = '';
                    while ($descRow = $descResult->fetch_assoc()) {
                        $disasterName = $descriptionLanguage == 'mm' ? $descRow['disaster_name_M'] : $descRow['disaster_name_E'];
                        $description .= '<li style="margin-bottom: 10px;">' . htmlspecialchars($descRow[$descriptionColumn]) . '</li>';
                    }
                    $description .= '</ul>';

                    if ($currentDisasterId !== $disasterId || $currentStage !== $stage) {
                        
                        $stageName = $stageTranslations[$descriptionLanguage][$stage];
                        echo '<h3>' . htmlspecialchars($disasterName) . ' (Stage: ' . htmlspecialchars($stageName) . ')</h3>';
                        $currentDisasterId = $disasterId;
                        $currentStage = $stage;
                    }

                    
                    echo $description;
                    echo '<form method="post" action="" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to unsave this item?\');">';
                    echo '<input type="hidden" name="disaster_id" value="' . htmlspecialchars($disasterId) . '">';
                    echo '<input type="hidden" name="stage" value="' . htmlspecialchars($stage) . '">';
                    echo '<input type="hidden" name="description_language" value="' . htmlspecialchars($descriptionLanguage) . '">';
                    echo '<button type="submit" class="save" name="unsave">Unsave</button>';
                    echo '</form>';
                    echo '<br><br><hr><br>'; 
                } else {
                    echo '<div class="description-item">';
                    echo '<h3>' . htmlspecialchars($disasterName) . '</h3>';
                    echo '<p>No description available for this disaster and stage.</p>';
                    echo '</div>';
                }
            }
        } else {
            echo '<p>No saved descriptions found.</p>';
        }
    } else {
        echo '<p>User not found.</p>';
    }
} else {
    echo '<p>User not logged in.</p>';
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
    <link rel="stylesheet" type="text/css" href="disaster.css">
    <link rel="stylesheet" type="text/css" href="home.css">
</head>
<body>
    <div class="bg">
        <center>
       
        </center>
    </div>
</body>
</html>
