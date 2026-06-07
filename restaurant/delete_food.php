<?php

session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];

/* GET RESTAURANT ID */

$getRestaurant = $conn->prepare("
    SELECT id
    FROM restaurant_details
    WHERE user_id = ?
");

$getRestaurant->execute([
    $user_id
]);

$restaurant = $getRestaurant->fetch(PDO::FETCH_ASSOC);

$restaurant_id = $restaurant['id'];

/* FOOD ID */

$food_id = $_POST['food_id'];

/* DELETE ONLY OWN FOOD */

$stmt = $conn->prepare("

    DELETE FROM foods

    WHERE id = ?
    AND restaurant_id = ?

");

$stmt->execute([
    $food_id,
    $restaurant_id
]);

echo "deleted";
?>