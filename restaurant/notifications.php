<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || 
    $_SESSION['role'] !== 'restaurant') {
    header("Location: ../index.php");
    exit;
}

// Restaurant ID lo
$restaurant = $conn->prepare(
    "SELECT id FROM restaurant_details 
     WHERE user_id = ?"
);
$restaurant->execute([$_SESSION['user_id']]);
$rest = $restaurant->fetch();
$restaurant_id = $rest['id'];

// Bell Count
$count = $conn->prepare(
    "SELECT COUNT(*) 
     FROM foods 
     WHERE restaurant_id = ? 
     AND status != 'pending'"
);
$count->execute([$restaurant_id]);
$nCount = $count->fetchColumn();

// Approved Items
$approvedQuery = $conn->prepare(
    "SELECT food_name FROM foods 
     WHERE restaurant_id = ? 
     AND status = 'approved'"
);
$approvedQuery->execute([$restaurant_id]);
$approvedItems = $approvedQuery->fetchAll();

// Rejected Items
$rejectedQuery = $conn->prepare(
    "SELECT food_name FROM foods
     WHERE restaurant_id = ? 
     AND status = 'rejected'"
);
$rejectedQuery->execute([$restaurant_id]);
$rejectedItems = $rejectedQuery->fetchAll();
?>