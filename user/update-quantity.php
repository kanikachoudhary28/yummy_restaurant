<?php
session_start();
include('../config/db.php');

$cart_id = $_POST['cart_id'];

$type = $_POST['type'];

$get = $conn->prepare("
    SELECT * FROM cart
    WHERE id = ?
");

$get->execute([$cart_id]);

$item = $get->fetch(PDO::FETCH_ASSOC);

$qty = $item['quantity'];

if($type == "increase"){

    $qty++;

}else{

    if($qty > 1){

        $qty--;

    }
}

$update = $conn->prepare("
    UPDATE cart
    SET quantity = ?
    WHERE id = ?
");

$update->execute([
    $qty,
    $cart_id
]);

echo "updated";

?>