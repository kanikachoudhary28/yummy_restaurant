<?php
session_start();

// Session mein save karo
$_SESSION['buy_now_food_id'] = $_POST['food_id'];

echo 'success';
?>