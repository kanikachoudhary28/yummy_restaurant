<?php

session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];

$food_id = $_POST['food_id'];

$check = $conn->prepare("
    SELECT * FROM wishlist
    WHERE user_id = ?
    AND food_id = ?
");

$check->execute([
    $user_id,
    $food_id
]);

$item = $check->fetch(PDO::FETCH_ASSOC);

if($item){

    $delete = $conn->prepare("
        DELETE FROM wishlist
        WHERE id = ?
    ");

    $delete->execute([
        $item['id']
    ]);

    echo "removed";

}else{

    $insert = $conn->prepare("
        INSERT INTO wishlist
        (user_id, food_id)
        VALUES (?, ?)
    ");

    $insert->execute([
        $user_id,
        $food_id
    ]);

    echo "added";
}
?>