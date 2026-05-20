<?php
include("header.php"); 
include("conn/config.php");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$sql = "SELECT title, img_url, info_text FROM info";
$result = $con->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="anonymous" referrerpolicy="no-referrer" />
    <title>Home Page</title>
</head>
<body>
 
<div class="container">
    <div class="slide">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $title = $row['title'];
                $image_url = $row['img_url'];
                $description = $row['info_text'];
                ?>
                <div class="item" style="background-image: url('<?php echo htmlspecialchars($image_url); ?>');">
                    <div class="content">
                        <div class="name" style="font-size: 25px;"><?php echo htmlspecialchars($title); ?></div>
                        <div class="des"><?php echo htmlspecialchars($description); ?></div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "No records found!";
        }
        $con->close();
        ?>
    </div>

    <div class="button">
        <button class="prev"><i class="fa-solid fa-arrow-left"></i></button>
        <button class="next"><i class="fa-solid fa-arrow-right"></i></button>
    </div>
</div>

<?php include("footer.php");?>
<script src="home.js"></script>

</body>
</html>
