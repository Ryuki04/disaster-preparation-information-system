<?php
include 'conn/config.php';

if (isset($_GET['u_id']) && !empty($_GET['u_id'])) {
    $user_id = $_GET['u_id'];
    $delete_sql = "DELETE FROM users where user_id=?";

    $stmt = $con->prepare($delete_sql);
    $stmt->bind_param('i', $user_id);
    
    if ($stmt->execute()) {
        echo "Record deleted successfully";
        header("Location: viewUsers.php");
        exit();
    } else {
        echo "Error deleting record: " . $con->error;
    }
    $stmt->close();
    $con->close();
} else {
    echo "Invalid User Id.";
}
?>
