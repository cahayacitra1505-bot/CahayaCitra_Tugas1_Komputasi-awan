<?php 
session_start();
if(isset($_SESSION['NIM'])){
session_destroy();}
$ref= @$_GET['q'];
header("location:admin.php");
?>