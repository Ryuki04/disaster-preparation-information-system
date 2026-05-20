<?php 
include("adminheader.php");
session_start();

displayHome();

function displayHome() { 
    include 'conn/config.php'; 

    $sql1 = "SELECT * FROM disasters";
    $result = mysqli_query($con, $sql1);
?>

<head>
    <link rel="stylesheet" href="ViewDisasters.css">
    <style>
        
        #searchInput {
            width: 300px;
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
            border-radius: 12px; 
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
            transition: all 0.3s ease;
        }
        
        #searchInput:focus {
            border-color: #aab7b8; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            outline: none;
        }

        .search-container {
            display: flex;
            justify-content: flex-end; 
            margin-bottom: 10px;
            margin-right: 250px;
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
    <div class="main-content" style="height: fit-content;">
        <h1 class="cd fw-bold fs-3 m-5 shadow-sm p-2" id="header" style="margin-top:40px;">View Disasters</h1>
        <div class="allstuinfo">
            
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Search" onkeyup="searchTable()">
            </div>
            
            <table id="stuInfoTable" style="border-style: solid;">
                <thead>
                    <tr class="ss">
                        <th>No</th>
                        <th>Disaster_E</th>
                        <th>Disaster_M</th>
                        <th>Edit_Status</th>
                        <th>Delete_Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = 0;
                    if ($result == true) {
                        foreach ($result as $row) { ?> 
                            <tr class="sss">
                                <td class='mm-myanmar3'><?php echo $count+=1; ?></td>
                                <td class='mm-myanmar3'><?php echo $row['disaster_name_E']; ?></td>
                                <td class='mm-myanmar3'><?php echo $row['disaster_name_M']; ?></td>
                                <td>
                                    <form method="get" action="EditDisaster.php" style="display:inline;">
                                        <input type="hidden" name="d_id" value="<?php echo $row['disaster_id']; ?>">
                                        <button type="submit" class="icon">Edit</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="get" action="DeleteDisaster.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this Disaster?');">
                                        <input type="hidden" name="d_id" value="<?php echo $row['disaster_id']; ?>">
                                        <button type="submit" class="icon">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } 
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function searchTable() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("stuInfoTable");
            tr = table.getElementsByTagName("tr");

            for (i = 1; i < tr.length; i++) { 
                tr[i].style.display = "none"; 
                td = tr[i].getElementsByTagName("td");
                
                for (var j = 1; j < 3; j++) { 
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = ""; 
                            break;
                        }
                    }
                }
            }
        }
    </script>
</body>
<?php
}
?>
