<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../index.php");
    exit;
}
$stmt = $conn->prepare("

SELECT

foods.*,

users.name AS restaurant_name,

wishlist.id AS wishlist_id

FROM foods

JOIN restaurant_details
ON foods.restaurant_id = restaurant_details.id

JOIN users
ON restaurant_details.user_id = users.id

LEFT JOIN wishlist
ON foods.id = wishlist.food_id
AND wishlist.user_id = ?

WHERE foods.status = 'approved'
");
$stmt->execute([
    $_SESSION['user_id']
]);

$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Food Menu</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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

        <h2 class="fw-bold mb-4">Food Menu</h2>

        <div class="row">

            <?php foreach($foods as $food): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">

                    <div class="position-relative">

                        <img src="../restaurant/uploads/<?php echo explode(',',$food['image'])[0]; ?>" class="card-img-top" height="220"
                            style="object-fit: cover;">

                        <button class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle wishlistBtn"
                            data-id="<?php echo $food['id']; ?>">

                            <?php if($food['wishlist_id']){ ?>

                            <i class="bi bi-heart-fill text-danger"></i>

                            <?php } else { ?>

                            <i class="bi bi-heart"></i>

                            <?php } ?>

                        </button>

                    </div>

                    <div class="card-body">

                        <h4 class="fw-bold">
                            <?php echo $food['food_name']; ?>
                        </h4>

                        <p>
                            <strong>Restaurant:</strong>
                            <?php echo $food['restaurant_name']; ?>
                        </p>

                        <p>
                            <strong>Price:</strong>
                            ₹<?php echo $food['price']; ?>
                        </p>

                        <p>
                            <strong>Description:</strong>
                            <?php echo $food['description']; ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center gap-2 mt-3">

                            <button class="btn btn-warning addCartBtn" data-id="<?php echo $food['id']; ?>">
                                Add To Cart
                            </button>

                            <button class="btn btn-warning buyNowBtn" data-id="<?php echo $food['id']; ?>">
                                Buy Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <?php endforeach; ?>

        </div>

    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/custom.js"></script>
</body>

</html>