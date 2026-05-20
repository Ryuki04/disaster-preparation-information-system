<?php
include("adminheader.php");
include 'conn/config.php';

if (isset($_GET['t_id'])) {
    $t_id = $_GET['t_id'];
    $sql = "SELECT T.stage, T.description_E, T.description_M 
            FROM techniques AS T
            
            WHERE T.technique_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $t_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_stage = $_POST['stage'];
        $new_description_E = $_POST['description_E'];
        $new_description_M = $_POST['description_M'];

        $update_sql = "UPDATE techniques AS T
                       
                       SET T.stage = ?, T.description_E = ?, T.description_M = ?
                       WHERE T.technique_id = ?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param('sssi', $new_stage, $new_description_E, $new_description_M, $t_id);
        
        if ($update_stmt->execute()) {
            echo "Record updated successfully";
            header("Location: ViewTechniques.php");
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
           text-align: center;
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
<body>
<h1 id="header" style="margin-top:40px;">Edit Techniques</h1>
    <form method="post">
        <table style="margin-top:40px;">
                    <tr class="ss">
                    <td><label>Stage</label></td>
                    <td><select name="stage" class="btn">
                        <option value="Before" >Before</option>
                        <option value="During" >During</option>
                        <option value="After" >After</option>
                    </select></td></tr>


               <tr class="ss"><td>
                    <label >Description in English</label></td>
                    <td><input type="text" class="btn" name="description_E" value=" <?php echo htmlspecialchars($item['description_E']); ?>">
                </td></tr>
                

                    <tr class="ss"><td>
                    <label >Description in Burmese</label></td>
                    <td><input type="text"  class="btn" name="description_M" value="<?php echo htmlspecialchars($item['description_M']); ?>">
                </td></tr>
                

                    <tr class="ss"><td colspan="2">
                    <input type="submit" value="Update" class="icon" id="ic"></td></tr>
                </table>
               
            </form>
        

</body>
</html>
<?php
    }
    $stmt->close();
} else {
    echo "Invalid Technique id";
}


?>
