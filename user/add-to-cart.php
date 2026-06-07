<?php
session_start();
include ('../config/db.php');
$user_id=$_SESSION['user_id'];
$food_id=$_POST['food_id'];

$check=$conn->prepare("select* from cart where user_id=? AND food_id=?");
$check->execute([
    $user_id,
    $food_id
]);
$item=$check->fetch(PDO::FETCH_ASSOC);
if($item){
    $newqty=$item['quantity']+1;
    $update=$conn->prepare("update cart set quantity=? where id=?
    ");
    $update->execute([
        $newqty,$item['id']
    ]);
    echo"quantity_updated";
}else{
    $insert=$conn->prepare("insert into cart (user_id,food_id,quantity) values(?,?,1)");
    $insert->execute([
        $user_id,$food_id
    ]);
    echo"added to cart";
}
?>