<?php


$getRestaurant = $conn->prepare("
SELECT id FROM restaurant_details
WHERE user_id = ?
");

$getRestaurant->execute([$_SESSION['user_id']]);

$restaurant = $getRestaurant->fetch(PDO::FETCH_ASSOC);

$restaurant_id = $restaurant['id'];

/* Total Foods */
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total_foods
    FROM foods
    WHERE restaurant_id = ?
");
$stmt->execute([$restaurant_id]);
$total_foods = $stmt->fetch(PDO::FETCH_ASSOC)['total_foods'];

/* Pending Foods */
$stmt = $conn->prepare("
    SELECT COUNT(*) AS pending_foods
    FROM foods
    WHERE restaurant_id = ? AND status = 'pending'
");
$stmt->execute([$restaurant_id]);
$pending_foods = $stmt->fetch(PDO::FETCH_ASSOC)['pending_foods'];

/* Approved Foods */
$stmt = $conn->prepare("
    SELECT COUNT(*) AS approved_foods
    FROM foods
    WHERE restaurant_id = ? AND status = 'approved'
");
$stmt->execute([$restaurant_id]);
$approved_foods = $stmt->fetch(PDO::FETCH_ASSOC)['approved_foods'];

/* Rejected Foods */
$stmt = $conn->prepare("
    SELECT COUNT(*) AS rejected_foods
    FROM foods
    WHERE restaurant_id = ? AND status = 'rejected'
");
$stmt->execute([$restaurant_id]);
$rejected_foods = $stmt->fetch(PDO::FETCH_ASSOC)['rejected_foods'];
?>