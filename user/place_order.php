<?php
session_start();
include('../config/db.php');

$user_id        = $_SESSION['user_id'];
$phone          = $_POST['phone'];
$address        = $_POST['address'];
$payment_method = $_POST['payment_method'];
$source         = $_POST['source'];

$items = [];
$total = 0;

if ($source === 'buynow') {

    $food_id = $_SESSION['buy_now_food_id'];

    $stmt = $conn->prepare("SELECT * FROM foods WHERE id = ?");
    $stmt->execute([$food_id]);
    $food = $stmt->fetch(PDO::FETCH_ASSOC);

    $items = [[
        'food_id'  => $food_id,
        'quantity' => 1,
        'price'    => $food['price']
    ]];

    $total = $food['price'];

} else {

    $stmt = $conn->prepare("
        SELECT cart.*, foods.price
        FROM cart
        JOIN foods ON cart.food_id = foods.id
        WHERE cart.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($cartItems as $item) {
        $items[] = [
            'food_id'  => $item['food_id'],
            'quantity' => $item['quantity'],
            'price'    => $item['price']
        ];
        $total += $item['price'] * $item['quantity'];
    }
}
$payment_id = $_POST['payment_id'] ?? '';
if ($payment_method === 'Razorpay' && !empty($payment_id)) {
    $payment_status = 'Paid';
} else {
    $payment_status = 'Pending';
}

$stmt = $conn->prepare("
    INSERT INTO orders (user_id, phone, address, total_amount, payment_method, payment_status, order_status,payment_id)
    VALUES (?, ?, ?, ?, ?, ?,'placed',?)
");
$stmt->execute([$user_id, $phone, $address, $total, $payment_method,$payment_status,$payment_id]);
$order_id = $conn->lastInsertId();


foreach ($items as $item) {
    $stmt = $conn->prepare("
        INSERT INTO order_items (order_id, food_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$order_id, $item['food_id'], $item['quantity'], $item['price']]);
}
if ($source === 'cart') {
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
}

echo 'success';
?>