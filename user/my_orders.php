<?php
session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT orders.*, foods.food_name, foods.image, order_items.quantity
    FROM orders
    JOIN order_items ON orders.id = order_items.order_id
    JOIN foods ON order_items.food_id = foods.id
    WHERE orders.user_id = ?
    ORDER BY orders.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJSqp7zjEN5SQwX_ftjoDA9MOdyuZUzNJg-Q&s"
                    width="45px" style="border-radius:8px">
                <span class="fw-bold fs-4">Yummy!</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="home.php" class="btn btn-outline-light">
                    <i class="bi bi-house-door-fill"></i>
                </a>
                <a href="cart.php" class="btn btn-outline-warning">
                    <i class="bi bi-cart-fill"></i>
                </a>
                <a href="wishlist.php" class="btn btn-danger">
                    <i class="bi bi-heart-fill"></i>
                </a>
                <a href="../logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="fw-bold mb-4">My Orders</h2>

        <?php if(empty($orders)): ?>
        <div class="alert alert-info">NO ORDERS YET!</div>
        <?php endif; ?>

        <?php foreach($orders as $order): ?>
            <div class="card shadow border-0 mb-4 p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold">Order #<?php echo $order['id']; ?></span>
            <span class="text-muted"><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></span>
            <span class="badge bg-warning text-dark"><?php echo $order['order_status']; ?></span>
        </div>

        <hr>
      

            <div class="d-flex align-items-center gap-3">
                <img src="../restaurant/uploads/<?php echo explode(',', $order['image'])[0]; ?>" width="80" height="80"
                    style="object-fit:cover;border-radius:8px;">

                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold mb-1"><?php echo $order['food_name']; ?></h5>
                    </div>
                    <p class="mb-1">Qty: <?php echo $order['quantity']; ?></p>
                    <p class="mb-1">Payment: <?php echo $order['payment_method']; ?></p>
                    <p class="mb-1">Phone: <?php echo $order['phone']; ?></p>
                    <p class="mb-1">Address: <?php echo $order['address']; ?></p>
                    <h6 class="fw-bold text-success">Total: ₹<?php echo $order['total_amount']; ?></h6>
                </div>
            </div>

        </div> 

        <?php endforeach; ?>

    </div>

</body>

</html>