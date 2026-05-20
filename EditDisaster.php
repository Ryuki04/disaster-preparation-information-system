<?php
include("adminheader.php");
include 'conn/config.php';

if (isset($_GET['d_id'])) {
    $d_id = $_GET['d_id'];
    $sql = "SELECT D.disaster_name_E,D.disaster_name_M 
            FROM disasters AS D
            
            WHERE D.disaster_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $d_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $new_disaster_name_E = $_POST['disaster_name_E'];
        $new_disaster_name_M = $_POST['disaster_name_M'];

        $update_sql = "UPDATE disasters AS D
                       
                       SET  D.disaster_name_E = ?, D.disaster_name_M = ?
                       WHERE D.disaster_id = ?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param('ssi', $new_disaster_name_E, $new_disaster_name_M,$d_id);
        
        if ($update_stmt->execute()) {
            echo "Record updated successfully";
            header("Location: ViewDisasters.php");
            exit();
        } else {
            echo "Error updating record: " . $con->error;
        }
        $update_stmt->close();
        $con->close();
    } else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Technique</title>
    <link rel="stylesheet" href="ViewDisasters.css">
    <style>

        .btn{
            width:200px;
            height: 30px;
           border-radius: 5px;
        }
        #ic{
            font-weight: bold;
            font-size: 15px;
        }
        body{
    background:  #e6acf3;
        background-repeat: no-repeat;
    background-size: cover;
    min-height: 100vh;
}

        .ss{
    height: 60px;
    width: 100px;
    background-color:#c95cea;
   font-size: 25px;
   font-family: 'Times New Roman', Times, serif;
}

.icon{
    background-color: #e6acf3;
width: 80px;
height: 35px; 
border-radius: 15px;
}


.icon:hover{
    background-color:#c95cea;
width: 80px;
height: 35px; 
border-radius: 15px;
shape-outside:black;
transform: translateY(-10px);
      transition: all ease 0.55s;
      cursor: pointer;
  
}
        
    </style>
</head>
<body style="min-height: 100vh;">
    <form method="post">
               
                   
<h1 id="header" style="margin-top:40px;">Edit Disaster</h1>
    <table style="margin-top: 50px;text-align:jusifty;"><tr class="ss"><td>
                    <label style="font-weight: bold;">Description in English:</label></td></tr>
                    <tr class="ss"><td><input type="text" class="btn" name="disaster_name_E" value="<?php echo htmlspecialchars($item['disaster_name_E']); ?>"></td></tr>
                
                    <tr class="ss"><td>
                    <label style="font-weight: bold;">Description in Burmese:</label></td></tr>
                    <tr class="ss"><td><input type="text" class="btn" name="disaster_name_M" value="<?php echo htmlspecialchars($item['disaster_name_M']); ?>"></td></tr>
                

                    <tr class="ss" ><td colspan='2'>
                    <input type="submit" value="Update" class="icon" id="ic" >
                    </td></tr>
                </table>
            </form>
        

</body>
</html>
<?php
    }
    $stmt->close();
} else {
    echo "Invalid Technique Name";
}


?>
