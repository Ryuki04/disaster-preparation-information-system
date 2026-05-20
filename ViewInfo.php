<?php 
include("adminheader.php");
session_start();

displayHome();

function displayHome() { 
    include 'conn/config.php'; 
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 10;
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $offset = ($page - 1) * $limit;

    $sql1 = "SELECT * FROM info LIMIT $limit OFFSET $offset"; 
    $result = mysqli_query($con, $sql1);

    $sqlCount = "SELECT COUNT(*) AS total FROM info";
    $countResult = mysqli_query($con, $sqlCount);
    $totalRecords = mysqli_fetch_assoc($countResult)['total'];
    $totalPages = ceil($totalRecords / $limit);
?>
<head>
    <link rel="stylesheet" href="ViewDisasters.css">
    <style>
        #searchInput {
            width: 300px;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            font-size: 16px;
            border-radius: 8px; /* Border radius for search bar */
        }
        .search-container {
            display: flex;
            justify-content: right;
            margin-bottom: 10px;
            margin-right: 250px;
        }
        select {
            padding: 8px 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
            cursor: pointer;
            margin-right: 10px;
        }
        select:focus {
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
   font-size: 20px;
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
.ssss{
    height: 60px;
    width: 100px;
    font-size: 20px;
    font-family: 'Times New Roman', Times, serif;
}
    </style>
</head>
<body>
    <div class="main-content" style="height: fit-content;">
        <h1 class="cd fw-bold fs-3 m-5 shadow-sm p-2" id="header" style="margin-top:40px;">View Info</h1>
        <div class="allstuinfo">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Search" onkeyup="searchTable()">
                <form method="post" id="limitForm">
                    <select name="limit" onchange="document.getElementById('limitForm').submit()">
                        <option value="10" <?php if ($limit == 10) echo 'selected'; ?>>10</option>
                        <option value="50" <?php if ($limit == 50) echo 'selected'; ?>>50</option>
                        <option value="100" <?php if ($limit == 100) echo 'selected'; ?>>100</option>
                        <option value="500" <?php if ($limit == 500) echo 'selected'; ?>>500</option>
                    </select>
                </form>
            </div>

            <table border="1"id="stuInfoTable" style="border-style:solid;">
                <thead>
                    <tr class="ss">
                        <th>No</th>
                        <th>Title</th>
                        <th>Info Text</th>
                        <th>Image</th>
                        <th>Edit Status</th>
                        <th>Delete Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = $offset;
                    if ($result == true) {
                        foreach ($result as $row) { 
                    ?> 
                    <tr class="sss">
                        <td class='mm-myanmar3'><?php echo ++$count; ?></td>
                        <td class='mm-myanmar3'><?php echo $row['title']; ?></td>
                        <td class='mm-myanmar3'><?php echo $row['info_text']; ?></td>
                        <td class='mm-myanmar3'>
                        <img src="<?php echo $row['img_url']; ?>" alt="Image" style="width: 100px; height: auto;">
                        </td>
                        <td>
                            <form method="get" action="EditInfo.php" style="display:inline;">
                                <input type="hidden" name="i_id" value="<?php echo $row['info_id']; ?>">
                                <button type="submit" class="icon">Edit</button>
                            </form>
                        </td>
                        <td>
                            <form method="get" action="DeleteInfo.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this Info?');">
                                <input type="hidden" name="i_id" value="<?php echo $row['info_id']; ?>">
                                <button type="submit" class="icon">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php } } ?>
                </tbody>
            </table>

            <div class="pagination">
                <form method="post" style="display: inline;">
                    <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                    <input type="hidden" name="page" value="1">
                    <button type="submit">First</button>
                </form>
                <?php if ($page > 1): ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                        <input type="hidden" name="page" value="<?php echo $page - 1; ?>">
                        <button type="submit">Prev</button>
                    </form>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                        <input type="hidden" name="page" value="<?php echo $i; ?>">
                        <button type="submit" <?php if ($i == $page) echo 'class="active"'; ?>><?php echo $i; ?></button>
                    </form>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                        <input type="hidden" name="page" value="<?php echo $page + 1; ?>">
                        <button type="submit">Next</button>
                    </form>
                <?php endif; ?>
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
                        if (j == 2) { 
                            var img = td[j].getElementsByTagName("img")[0];
                            if (img && img.src.toUpperCase().indexOf(filter) > -1) {
                                tr[i].style.display = ""; 
                                break;
                            }
                        } else {
                            txtValue = td[j].textContent || td[j].innerText;
                            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                tr[i].style.display = ""; 
                                break;
                            }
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
