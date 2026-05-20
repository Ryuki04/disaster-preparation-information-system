<?php
include("adminheader.php");
include 'conn/config.php';

if (isset($_GET['i_id'])) {
    $i_id = $_GET['i_id'];
    $sql = "SELECT I.info_text, I.img_url, I.title 
            FROM info AS I
            WHERE I.info_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $i_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_info_text = $_POST['info_text'];
        $new_title = $_POST['title'];

        if (isset($_FILES['img_url']) && $_FILES['img_url']['error'] == 0) {
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($_FILES["img_url"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            if ($imageFileType != "jpg" && $imageFileType != "jpeg") {
                echo "Sorry, only JPG files are allowed.";
            } else {
                if (move_uploaded_file($_FILES["img_url"]["tmp_name"], $target_file)) {
                    $img_url = $target_file;
                } else {
                    echo "Sorry, there was an error uploading your file.";
                }
            }
        } else {
            $img_url = $item['img_url'];
        }

        $update_sql = "UPDATE info AS I
                       SET I.title=?, I.info_text=?, I.img_url=?
                       WHERE I.info_id=?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param('sssi', $new_title, $new_info_text, $img_url, $i_id);
        
        if ($update_stmt->execute()) {
            echo "Record updated successfully";
            header("Location: ViewInfo.php");
            exit();
        } else {
            echo "Error updating record: " . $con->error;
        }
        $update_stmt->close();
        $con->close();
    }
} else {
    echo "Invalid Info ID";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Technique</title>
    <style>
        table {
            text-align: center;
            width: 50%;
            border-collapse: collapse;
            margin-left: 400px;
        }
        #header {
            text-align: center;
            font-size: 40px;
            font-family: 'Times New Roman', Times, serif;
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
        .sss {
            height: 60px;
            width: 100px;
            font-size: 20px;
            font-family: 'Times New Roman', Times, serif;
        }
        .c {
            font-family: 'Times New Roman', Times, serif;
            font-size: 15px;
        }
        .i {
            font-size: 30px;
        }
        .img-preview {
            max-width: 100px; 
            height: auto;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <h1 id="header" style="margin-top:40px;">Edit Info</h1>
        <table style="border-style:solid;margin-top:50px;">
            <tr class="ss">
                <td><label class="i">Title</label></td>
                <td><textarea name="title" rows="4" cols="50" style="border-radius: 5px;"><?php echo htmlspecialchars($item['title']); ?></textarea></td>
            </tr>
            <tr class="ss">
                <td><label class="i">Info Text</label></td>
                <td><textarea name="info_text" rows="4" cols="50" style="border-radius: 5px;"><?php echo htmlspecialchars($item['info_text']); ?></textarea></td>
            </tr>
            <tr class="ss">
                <td><label>Current Image</label></td>
                <td>
                    <img src="<?php echo htmlspecialchars($item['img_url']); ?>" alt="Current Image" class="img-preview" id="current-img">
                </td>
            </tr>
            <tr class="ss">
                <td><label>New Image Upload (Only .jpg & .jpeg)</label></td>
                <td>
                    <input type="file" name="img_url" accept=".jpg,.jpeg" class="c" id="img-upload" onchange="previewImage()">
                    <br>
                    <img id="new-img-preview" class="img-preview" style="display: none;">
                </td>
            </tr>
            <tr class="ss">
                <td colspan="2">
                    <input type="submit" value="Update" class="icon" style="font-size: 15px;font-weight:bold;">
                </td>
            </tr>
        </table>
    </form>

    <script>
        function previewImage() {
            const fileInput = document.getElementById('img-upload');
            const file = fileInput.files[0];
            const imgPreview = document.getElementById('new-img-preview');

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
