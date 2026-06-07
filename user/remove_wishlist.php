<?php
session_start();
include('../config/db.php');

$id = $_POST['food_id'];

$stmt = $conn->prepare("DELETE FROM wishlist WHERE id = ?");
$stmt->execute([$id]);

echo 'deleted';
?>