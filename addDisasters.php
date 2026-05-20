<?php 


require_once("conn/config.php"); 
include("adminheader.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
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
<body style="min-height: 100vh;background: #e6acf3;">
  <form method="POST">
  <h1 id="header" style="margin-top:40px;">Add Disaster</h1>
  <table style="margin-top: 50px;text-align:jusifty;background-color:#c95cea;">
    <tr class="ss"><td>
    <label style="font-weight: bold;">Disaster in English : </label></td></tr>
    <tr class="ss">
    <td><input type="text" name="disaster_E" class="btn"></td></tr>

    <tr class="ss">
      <td><label style="font-weight: bold;">Disaster in Burmese : </label></td></tr>
    <tr class="ss"><td><input type="text" name="disaster_M" class="btn"></td>
  </tr>

    <tr class="ss">
    <td><input type="submit" value="ADD" name="subbtn" class="icon" style="font-weight: bold;">
    <input type="reset" value="CLEAR" class="icon" style="font-weight: bold;"></td></tr></table>
  </form>
</body>
</html>

<?php
    if (isset($_POST['subbtn'])) {
       $dis_E = $_POST["disaster_E"];
       $dis_M = $_POST["disaster_M"];

       $sql= "INSERT INTO disasters (disaster_name_E,disaster_name_M) 
       VALUES (?, ?)";

$stmt = $con->prepare($sql);
$stmt->bind_param("ss",$dis_E,$dis_M);
$stmt->execute();
   
    }


   

    ?>