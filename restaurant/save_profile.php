<?php
session_start();
include '../config/db.php';

$user_id = $_SESSION['user_id'];

$owner = $_POST['owner_name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$open = $_POST['opening_time'];
$close = $_POST['closing_time'];
$desc = $_POST['description'];

// check exists
$check = "SELECT * FROM restaurant_details WHERE user_id=$user_id";
$res = $conn->query($check);

if($res->num_rows > 0){

    $sql = "UPDATE restaurant_details SET 
        owner_name='$owner',
        phone='$phone',
        address='$address',
        opening_time='$open',
        closing_time='$close',
        description='$desc'
        WHERE user_id=$user_id";

} else {

    $sql = "INSERT INTO restaurant_details 
    (user_id, owner_name, phone, address, opening_time, closing_time, description)
    VALUES 
    ($user_id, '$owner', '$phone', '$address', '$open', '$close', '$desc')";
}

$conn->query($sql);

echo "Profile saved successfully!";
?>