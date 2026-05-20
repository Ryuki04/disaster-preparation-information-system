<?php 
$con = mysqli_connect('localhost','root','');
mysqli_select_db($con,'dpis');
mysqli_set_charset($con,'utf8') or die('Could not connect: ');
?>