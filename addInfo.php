<?php
include("adminheader.php");
include 'conn/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $info_text = $_POST['info_text'];
    $title = $_POST["title"];
    $img_url = null;

    if (isset($_FILES['img_url']) && $_FILES['img_url']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["img_url"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if ($imageFileType != "jpg" && $imageFileType != "jpeg") {
            echo "Sorry, only JPG or JPEG files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["img_url"]["tmp_name"], $target_file)) {
                $img_url = $target_file;
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    }

    if ($img_url) {
        $sql = "INSERT INTO info (title, info_text, img_url) VALUES (?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('sss', $title, $info_text, $img_url);

        if ($stmt->execute()) {
            echo "Record added successfully";
            header("Location: ViewInfo.php");
            exit();
        } else {
            echo "Error adding record: " . $con->error;
        }
        $stmt->close();
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Info</title>
    <style>
        table {
            text-align: center;
            width: 50%;
            border-collapse: collapse;
            margin-left: 400px;
        }
        body {
            background: #e6acf3;
            background-repeat: no-repeat;
            background-size: cover;
            min-height: 100vh;
        }
        .ss {
            height: 60px;
            width: 100px;
            background-color: #c95cea;
            font-size: 25px;
            font-family: 'Times New Roman', Times, serif;
        }
        .icon {
            background-color: #e6acf3;
            width: 80px;
            height: 35px; 
            border-radius: 15px;
        }
        .icon:hover {
            background-color: #c95cea;
            width: 80px;
            height: 35px; 
            border-radius: 15px;
            shape-outside: black;
            transform: translateY(-10px);
            transition: all ease 0.55s;
            cursor: pointer;
        }
        .c {
            font-family: 'Times New Roman', Times, serif;
            font-size: 15px;
        }
        .i {
            font-size: 30px;
        }
        #header {
            text-align: center;
            font-size: 40px;
            font-family: 'Times New Roman', Times, serif;
        }
        .img-preview {
            max-width: 200px; /* Limit size for the preview */
            height: auto;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <h1 id="header" style="margin-top:40px;">Add Info</h1>
        <table style="border-style:solid;margin-top:50px;">
            <tr class="ss">
                <td><label class="i">Title:</label></td>
                <td><textarea name="title" rows="4" cols="50" style="border-radius: 5px;"></textarea></td>
            </tr>
            <tr class="ss">
                <td><label class="i">Info Text:</label></td>
                <td><textarea name="info_text" rows="4" cols="50" style="border-radius: 5px;"></textarea></td>
            </tr>
            <tr class="ss">
                <td><label>Image Upload (Only .jpg or .jpeg)</label></td>
                <td>
                    <input type="file" name="img_url" accept=".jpg,.jpeg" class="c" id="img-upload" onchange="previewImage()">
                    <br>
                    <img id="img-preview" class="img-preview" style="display: none;">
                </td>
            </tr>
            <tr class="ss">
                <td colspan='2'><input type="submit" value="Add Info" class="icon" style="font-size: 15px;font-weight:bold;"></td>
            </tr>
        </table>
    </form>

    <script>
        function previewImage() {
            const fileInput = document.getElementById('img-upload');
            const file = fileInput.files[0];
            const imgPreview = document.getElementById('img-preview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block'; 
                };
                reader.readAsDataURL(file);
            } else {
                imgPreview.style.display = 'none'; 
            }
        }
    </script>
</body>
</html>
