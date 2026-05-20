<?php
session_start();


unset(
    $_SESSION['auth'],
    $_SESSION['user_email']
);


session_unset();
session_write_close();

header("Location:login.php");
exit();
?>
