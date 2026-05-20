<?php 
include("adminheader.php");
session_start();

displayHome();

function displayHome() { 
    include 'conn/config.php'; 

    
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 10;
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $offset = ($page - 1) * $limit;

    $sql1 = "SELECT 
        D.disaster_name_E,
        D.disaster_name_M,
        T.stage,
        T.description_E,
        T.description_M,
        T.technique_id
    FROM 
        techniques AS T
    JOIN 
        disasters AS D 
    ON 
        D.disaster_id = T.disaster_id
    LIMIT $limit OFFSET $offset";
    
    $result = mysqli_query($con, $sql1);

    
    $sqlCount = "SELECT COUNT(*) AS total FROM techniques";
    $countResult = mysqli_query($con, $sqlCount);
    $totalRecords = mysqli_fetch_assoc($countResult)['total'];
    $totalPages = ceil($totalRecords / $limit);
?>
<html>
<head>
<style>
    #header {
    text-align: center;
}
table {
    text-align: center;
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid black;
    padding: 5px;
    margin: 20px auto;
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
.sss {
    height: 60px;
    font-size: 20px;
    font-family: 'Times New Roman', Times, serif;
}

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
}
.select-container {
    margin: 20px 20px;
    text-align: left; 
}
select {
    padding: 8px 12px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #f9f9f9;
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    cursor: pointer;
}
select:focus {
    outline: none;
    border-color: rgb(178, 178, 95);
    background-color: #fff;
}
.pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}
.pagination form {
    display: inline;
}
.pagination button {
    margin: 0 5px;
    padding: 8px 16px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background-color: #f1f1f1;
    color: #000;
    cursor: pointer;
}
.pagination button.active {
    background-color: rgb(178, 178, 95);
    color: white;
    border: 1px solid rgb(178, 178, 95);
}

</style>
</head>
<body>
    <div class="main-content" style="height: fit-content;">
        <h1 class="cd fw-bold fs-3 m-5 shadow-sm p-2" id="header" style="margin-top:40px;">View Techniques</h1>
        <div class="allstuinfo">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Search" onkeyup="searchTable()">
                <form method="post" id="limitForm" style="margin-left: 10px;">
                    <select name="limit" onchange="document.getElementById('limitForm').submit()">
                        <option value="10" <?php if ($limit == 10) echo 'selected'; ?>>10</option>
                        <option value="50" <?php if ($limit == 50) echo 'selected'; ?>>50</option>
                        <option value="100" <?php if ($limit == 100) echo 'selected'; ?>>100</option>
                        <option value="500" <?php if ($limit == 500) echo 'selected'; ?>>500</option>
                    </select>
                </form>
            </div>
            <table id="stuInfoTable" border="1">
                <thead>
                    <tr class="ss">
                        <th>No</th>
                        <th>Disaster_E</th>
                        <th>Disaster_M</th>
                        <th>Stage</th>
                        <th>Description_E</th>
                        <th>Description_M</th>
                        <th>Edit_Status</th>
                        <th>Delete_Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = $offset;
                    if ($result == true) {
                        foreach ($result as $row) { ?> 
                            <tr>
                                <td class='mm-myanmar3'><?php echo ++$count; ?></td>
                                <td class='mm-myanmar3'><?php echo $row['disaster_name_E']; ?></td>
                                <td class='mm-myanmar3'><?php echo $row['disaster_name_M']; ?></td>
                                <td class='mm-myanmar3'><?php echo $row['stage']; ?></td>
                                <td class='mm-myanmar3'><?php echo $row['description_E']; ?></td>
                                <td class='mm-myanmar3'><?php echo $row['description_M']; ?></td>
                                <td>
                                    <form method="get" action="EditTechnique.php" style="display:inline;">
                                        <input type="hidden" name="t_id" value="<?php echo $row['technique_id']; ?>">
                                        <button type="submit" class="icon">Edit</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="get" action="DeleteTechnique.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this Technique?');">
                                        <input type="hidden" name="tid" value="<?php echo $row['technique_id']; ?>">
                                        <button type="submit" class="icon">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } 
                    } ?>
                </tbody>
            </table>
            <div class="pagination">
                <form method="post" style="display: inline;">
                    <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                    <input type="hidden" name="page" value="1">
                    <button type="submit">First</button>
                </form>
                <form method="post" style="display: inline;">
                    <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                    <input type="hidden" name="page" value="<?php echo max($page - 1, 1); ?>">
                    <button type="submit">Previous</button>
                </form>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                        <input type="hidden" name="page" value="<?php echo $i; ?>">
                        <button type="submit" <?php if ($i == $page) echo 'class="active"'; ?>><?php echo $i; ?></button>
                    </form>
                <?php endfor; ?>
                <form method="post" style="display: inline;">
                    <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                    <input type="hidden" name="page" value="<?php echo min($page + 1, $totalPages); ?>">
                    <button type="submit">Next</button>
                </form>
                <form method="post" style="display: inline;">
                    <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                    <input type="hidden" name="page" value="<?php echo $totalPages; ?>">
                    <button type="submit">Last</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function searchTable() {
            var input, filter, table, tr, td, i, j, txtValue;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("stuInfoTable");
            tr = table.getElementsByTagName("tr");

            for (i = 1; i < tr.length; i++) {
                tr[i].style.display = "none"; 
                td = tr[i].getElementsByTagName("td");
                
                for (j = 1; j < 7; j++) { 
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
</html>
<?php
}
?>
