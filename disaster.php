<?php
include("header.php");
include("conn/config.php");


if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'already_saved':
            echo '<p style="color: red;">You have already saved this description.</p>';
            break;
        case 'user_not_found':
            echo '<p style="color: red;">User not found.</p>';
            break;
        case 'not_logged_in':
            echo '<p style="color: red;">You are not logged in.</p>';
            break;
        case 'invalid_data':
            echo '<p style="color: red;">Invalid data provided.</p>';
            break;
    }
}
?>

<style>
    ul {
        list-style-type: circle; 
        padding-left: 20px; 
    }
    ul li {
        text-align: left;
        font-size: 20px;
        font-weight: bold;
        font-family: 'Times New Roman', Times, serif;
        line-height: 2;
    }
   
.button-box {
    display: flex;
    justify-content: center; 
    margin-bottom: 20px; 
}


.toggle-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin: 0 5px; 
    font-size: 16px;
    font-weight: bold;
    transition: background-color 0.3s, color 0.3s;
}


.toggle-btn.selected {
    background-color: #bbeef0;
    color: black;
}


.toggle-btn:not(.selected) {
    background-color: #a4faa0;
    color: black; 
}

</style>

<?php

$lang = isset($_GET['lang']) && $_GET['lang'] == 'mm' ? 'mm' : 'en';

if ($lang == 'en') {
    $stateOptions = [
        'Before' => 'Before',
        'During' => 'During',
        'After' => 'After'
    ];
    $disasterPlaceholder = 'Disasters';
    $statePlaceholder = 'State';
    $submitText = 'Submit';
} else {
    $stateOptions = [
        'Before' => 'မဖြစ်ခင်',
        'During' => 'ဖြစ်နေစဥ်',
        'After' => 'ဖြစ်ပြီးနောက်'
    ];
    $disasterPlaceholder = 'ဘေးအန္တရာယ်များ';
    $statePlaceholder = 'အခြေအနေ';
    $submitText = 'တင်သွင်းပါ';
}

$description = '';

$selectedDisasterId = isset($_POST['disaster_id']) ? intval($_POST['disaster_id']) : '';
$selectedStage = isset($_POST['stage']) ? $_POST['stage'] : '';
$saveDescription = isset($_POST['save_description']) ? true : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedDisasterId && $selectedStage) {
    $descriptionColumn = $lang == 'en' ? 'description_E' : 'description_M';
    $descSql = "SELECT $descriptionColumn FROM techniques WHERE disaster_id = ? AND stage = ?";
    $stmt = $con->prepare($descSql);
    $stmt->bind_param('is', $selectedDisasterId, $selectedStage);
    $stmt->execute();
    $descResult = $stmt->get_result();

    if ($descResult->num_rows > 0) {
        $description = '<ul>'; 
        while ($row = $descResult->fetch_assoc()) {
            $description .= '<li>' . htmlspecialchars($row[$descriptionColumn]) . '</li>';
        }
        $description .= '</ul>';
    } else {
        $description = '<p>No description available</p>';
    }
}

$disasterSql = "SELECT disaster_id, disaster_name_E, disaster_name_M FROM disasters";
$disasterResult = $con->query($disasterSql);

$colorArray = ['#FFFACD', '#E6E6FA', '#FFF0F5', '#ADD8E6', '#FFB6C1', '#D8BFD8', '#CCFFCC', '#FFFF99', '#FFCCFF', '#D9FFCC'];
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
    <link rel="stylesheet" type="text/css" href="disaster.css">
    <link rel="stylesheet" type="text/css" href="home.css">
</head>

<body>
<div class="bg">
    <div class="form-box">
        <div class="button-box">
            <button class="toggle-btn <?php echo $lang == 'en' ? 'selected' : ''; ?>" onclick="window.location.href='?lang=en'">English</button>
            <button class="toggle-btn <?php echo $lang == 'mm' ? 'selected' : ''; ?>" onclick="window.location.href='?lang=mm'">Burmese</button>
        </div>
    </div>

    <center>
        <form method="post" action="">
            <input type="hidden" name="lang" value="<?php echo htmlspecialchars($lang); ?>">

            <select name="disaster_id" size="1" class="dd">
                <option style="background-color: rgb(118, 224, 101); display: none;"><?php echo $disasterPlaceholder; ?></option>
                <?php
                if ($disasterResult->num_rows > 0) {
                    $colorIndex = 0; 
                    while ($row = $disasterResult->fetch_assoc()) {
                        $disasterId = $row['disaster_id'];
                        $disasterName = htmlspecialchars($lang == 'en' ? $row['disaster_name_E'] : $row['disaster_name_M']);
                        $color = $colorArray[$colorIndex % count($colorArray)];
                        $colorIndex++; 

                        
                        $selected = ($selectedDisasterId == $disasterId) ? 'selected' : '';
                        echo '<option value="' . $disasterId . '" style="background-color: ' . $color . ';" ' . $selected . '>' . $disasterName . '</option>';
                    }
                } else {
                    $noDisasterText = $lang == 'en' ? 'No disasters found' : 'ဘေးအန္တရာယ်များမတွေ့ပါ';
                    echo '<option disabled>' . $noDisasterText . '</option>';
                }
                ?>
            </select>

            <select name="stage" size="1" class="ss">
                <option style="background-color:#ADD8E6; display: none;"><?php echo $statePlaceholder; ?></option>
                <?php
                $colorIndex = 0; 
                foreach ($stateOptions as $key => $value) {
                    $color = $colorArray[$colorIndex % count($colorArray)];
                    $colorIndex++; 

                    $selected = ($selectedStage == $key) ? 'selected' : '';
                    echo "<option value=\"{$key}\" style=\"background-color: {$color};\" {$selected}>{$value}</option>";
                }
                ?>
            </select>

            <button type="submit" class="save"><?php echo $submitText; ?></button>
        </form>

        <div id="description-box" style="padding: 10px; margin-top: 10px;">
            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($description)): ?>
                <?php echo $description; ?>
                
                <form method="post" action="save_description.php" style="margin-top: 10px;">
                    <input type="hidden" name="disaster_id" value="<?php echo htmlspecialchars($selectedDisasterId); ?>">
                    <input type="hidden" name="stage" value="<?php echo htmlspecialchars($selectedStage); ?>">
                    <input type="hidden" name="lang" value="<?php echo htmlspecialchars($lang); ?>">
                    <input type="hidden" name="description" value="<?php echo htmlspecialchars(strip_tags($description)); ?>">
                    
                    <button type="submit" class="save">Save</button>
                </form>
            <?php endif; ?>
        </div>
    </center>
</div>
</body>
</html>
