<?php
session_start();
include ("../config/db.php");

$user_id=$_SESSION['user_id'];
$stmt=$conn->prepare("
select cart.id as cart_id,cart.quantity,
cart.food_id,
foods.food_name,
foods.price,
foods.image,
users.name as restaurant_name
from cart
JOIN foods
ON cart.food_id = foods.id

JOIN restaurant_details
ON foods.restaurant_id = restaurant_details.id

JOIN users
ON restaurant_details.user_id = users.id

WHERE cart.user_id = ?

");
$stmt->execute([$user_id]);
$carts=$stmt->fetchAll(PDO::FETCH_ASSOC);
$total_bill = 0;

foreach($carts as $cart){

    $total_bill += $cart['price'] * $cart['quantity'];

}
?>
<!DOCTYPE html>
<html>

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <title>Cart</title>

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container">

        <a class="navbar-brand" href="#">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJSqp7zjEN5SQwX_ftjoDA9MOdyuZUzNJg-Q&s"
                    width="45px" style="border-radius: 8px" ;>
                <span class=" fw-bold fs-4">Yummy!</span>
            </a>

        <div class="d-flex align-items-center gap-3">

            <a href="home.php" class="btn btn-outline-light">
                <i class="bi bi-house-door-fill"></i>
            </a>

            <a href="cart.php" class="btn btn-outline-warning position-relative">

                <i class="bi bi-cart-fill"></i>

            </a>

            <a href="wishlist.php" class="btn btn-danger position-relative">

                <i class="bi bi-heart-fill"></i>

            </a>

            <a href="../logout.php" class="btn btn-outline-light">
                Logout
            </a>

        </div>

    </div>

</nav>

    <div class="container mt-5">

        <h2 class="fw-bold mb-4">
            Your Cart
        </h2>

        <div class="row">

            <?php foreach($carts as $cart): ?>

            <div class="col-md-4 mb-4">

                <div class="card shadow h-100">

                    <img src="../restaurant/uploads/<?php echo explode(',', $cart['image'])[0]; ?>" class="card-img-top" height="220"
                        style="object-fit:cover;">

                    <div class="card-body">

                        <h4>
                            <?php echo $cart['food_name']; ?>
                        </h4>

                        <p>
                            <strong>Restaurant:</strong>
                            <?php echo $cart['restaurant_name']; ?>
                        </p>

                        <p>
                            <strong>Price:</strong>
                            ₹<?php echo $cart['price']; ?>
                        </p>

                        <p>
                            <strong>Quantity:</strong>
                            <?php echo $cart['quantity']; ?>
                        </p>

                        <p>
                            <strong>Total:</strong>

                            ₹<?php echo $cart['price'] * $cart['quantity']; ?>
                        </p>
                        <div class="d-flex align-items-center gap-2 mt-3">

                            <button class="btn btn-dark decreaseBtn" data-id="<?php echo $cart['cart_id']; ?>">
                                -
                            </button>

                            <span class="fw-bold">
                                <?php echo $cart['quantity']; ?>
                            </span>

                            <button class="btn btn-dark increaseBtn" data-id="<?php echo $cart['cart_id']; ?>">
                                +
                            </button>

                        </div>
                        <div class="d-flex justify-content-between align-items-center ">
                        <button class="btn btn-warning mt-3 buyNowBtn"  data-id="<?php echo $cart['food_id'] ;?>">

                            Buy Now

                        </button>
                        <button class="btn btn-danger mt-3 removeCartBtn" data-id="<?php echo $cart['cart_id']; ?>">

                            Remove

                        </button>
            </div>
                    </div>

                </div>

            </div>

            <?php endforeach; ?>

        </div>
        <div class="card shadow p-4 mt-4">

    <h3 class="fw-bold">

        Grand Total:
        ₹<?php echo $total_bill; ?>

    </h3>

    <a href="checkout.php"
    class="btn btn-success mt-3">

        Proceed To Checkout

    </a>

</div>

    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/custom.js"></script>
</body>

</html>