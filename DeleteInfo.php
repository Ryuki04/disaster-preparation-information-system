<?php
include 'conn/config.php';

if (isset($_GET['i_id']) && !empty($_GET['i_id'])) {
    $i_id = $_GET['i_id'];
    $delete_sql = "DELETE FROM info where info_id=?";

    $stmt = $con->prepare($delete_sql);
    $stmt->bind_param('i', $i_id);
    
    if ($stmt->execute()) {
        echo "Record deleted successfully";
        header("Location: viewInfo.php");
        exit();
    } else {
        echo "Error deleting record: " . $con->error;
    }
    $stmt->close();
    $con->close();
} else {
    echo "Invalid Description name.";
}
?>