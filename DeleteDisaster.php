<?php
include 'conn/config.php';

if (isset($_GET['d_id']) && !empty($_GET['d_id'])) {
    $d_id = $_GET['d_id'];
    $delete_sql = "DELETE FROM disasters where disaster_id=?";

    $stmt = $con->prepare($delete_sql);
    $stmt->bind_param('i', $d_id);
    
    if ($stmt->execute()) {
        echo "Record deleted successfully";
        header("Location: viewDisasters.php");
        exit();
    } else {
        echo "Error deleting record: " . $con->error;
    }
    $stmt->close();
    $con->close();
} else {
    echo "Invalid disaster id.";
}
?>