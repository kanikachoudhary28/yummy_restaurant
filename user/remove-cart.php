<?php
session_start();
include('../config/db.php');
$cart_id=$_POST['cart_id'];
$stmt=$conn->prepare("
delete from cart where id=?;
");
$stmt->execute([$cart_id]);
echo"Removed";
?>