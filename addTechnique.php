<?php 
// Include the required configuration and connection files
include("conn/config.php");

// Form submission processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the disaster name from the form
    $disaster_name = $_POST["disaster"];

    // Query to get the disaster ID from the disaster name
    $sql = "SELECT disaster_id FROM disasters WHERE disaster_name_E = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $disaster_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $disaster = $result->fetch_assoc();

    // If the disaster is found, proceed with insertion of technique data
    if ($disaster) {
        $disaster_id = $disaster["disaster_id"];
        $stage = $_POST["stage"];
        $d_E = $_POST["d_E"];
        $d_M = $_POST["d_M"];

        // Query to insert the new technique
        $sql2 = "INSERT INTO techniques (disaster_id, stage, description_E, description_M) VALUES (?, ?, ?, ?)";
        $stmt2 = $con->prepare($sql2);
        $stmt2->bind_param("isss", $disaster_id, $stage, $d_E, $d_M);
        $stmt2->execute();

        // If the insertion is successful, redirect to the same page
        if ($stmt2->affected_rows > 0) {
            header("Location: addTechnique.php");
            exit(); // Ensure script termination after redirection
        } else {
            echo "Error: " . $stmt2->error;
        }
        $stmt2->close();
    } else {
        echo "Error: Disaster not found.";
    }

    $stmt->close();
}

// Include the admin header after processing the form
include("adminheader.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Technique</title>
    <link rel="stylesheet" href="ViewDisasters.css">
    <style>
        body {
            background: #e6acf3;
        }

        .a {
            text-align: center;
            margin-top: 100px;
        }

        .btn {
            width: 200px;
            height: 30px;
            border-radius: 5px;
            align-items: center;
        }

        #ic {
            font-weight: bold;
            font-size: 15px;
        }

        label {
            font-weight: bold;
        }

        textarea {
            border-radius: 5px;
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
            transform: translateY(-10px);
            transition: all ease 0.55s;
            cursor: pointer;
        }
    </style>
</head>
<body style="min-height: 100vh;">
    <form method="POST">
        <h1 id="header" style="margin-top:40px;">Add Technique</h1>
        <table style="margin-top: 50px;text-align:justify;">
            <tr class="ss">
                <td><label>Disaster:</label></td>
                <td>
                    <select name="disaster" class="btn">
                        <?php
                        // Fetch and display disasters in the dropdown
                        $query = "SELECT disaster_name_E FROM disasters";
                        $result = mysqli_query($con, $query);

                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . htmlspecialchars($row['disaster_name_E']) . "'>" . htmlspecialchars($row['disaster_name_E']) . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr class="ss">
                <td><label>Stage:</label></td>
                <td>
                    <select name="stage" class="btn">
                        <option value="Before">Before</option>
                        <option value="During">During</option>
                        <option value="After">After</option>
                    </select>
                </td>
            </tr>

            <tr class="ss">
                <td><label>Description in English:</label></td>
                <td><textarea name="d_E" cols="40" rows="6"></textarea></td>
            </tr>

            <tr class="ss">
                <td><label>Description in Burmese:</label></td>
                <td><textarea name="d_M" cols="40" rows="6"></textarea></td>
            </tr>

            <tr class="ss">
                <td colspan="2">
                    <input type="submit" value="Submit" class="icon" id="ic" style="margin-left: 300px;">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
