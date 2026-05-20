<?php
session_start();


unset(
    $_SESSION['auth'],
    $_SESSION['admin_email'],
    $_SESSION['admin_psw']
);


session_unset();
session_write_close();


header("Location:login.php");
exit();
?>
