<?php
include 'conn/config.php';

if (isset($_GET['tid']) && !empty($_GET['tid'])) {
    $technique_id = $_GET['tid'];
    $delete_sql = "DELETE FROM techniques where technique_id=?";

    $stmt = $con->prepare($delete_sql);
    $stmt->bind_param('i', $technique_id);
    
    if ($stmt->execute()) {
        echo "Record deleted successfully";
        header("Location: viewTechniques.php");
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
