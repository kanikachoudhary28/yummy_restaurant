<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../index.php");
    exit;
}
$countStmt = $conn->prepare("
    SELECT COUNT(*) as total
    FROM cart
    WHERE user_id = ?
");
$countStmt->execute([$_SESSION['user_id']]);

$count = $countStmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJSqp7zjEN5SQwX_ftjoDA9MOdyuZUzNJg-Q&s"
                    width="45" height="45" class="rounded">
                <span class="fw-bold fs-4">Yummy!</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto gap-2">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="home.php" class="btn btn-warning fw-bold">
                            <i class="fa-solid fa-gauge-high me-2"></i>
                            Dashboard
                        </a>
                    </li>

                    <!-- Menu -->
                    <li class="nav-item">
                        <a href="menu.php" class="btn btn-warning fw-bold">
                            <i class="fa-solid fa-utensils me-2"></i>
                            Food Menu
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="cart.php" class="btn btn-outline-warning position-relative">

                            <i class="bi bi-cart-fill"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                                <?php echo $count['total']??0; ?>

                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="wishlist.php" class="btn btn-danger position-relative">

                            <i class="bi bi-heart-fill"></i>

                        </a>
                    </li>

                    <!-- Orders -->
                    <li class="nav-item">
                        <a href="my_orders.php" class="btn btn-outline-light fw-bold">
                            <i class="fa-solid fa-cart-shopping me-2"></i>
                            My Orders
                        </a>
                    </li>

                    <!-- Logout -->
                    <li class="nav-item">
                        <a href="../logout.php" class="btn btn-danger fw-bold">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>
                            Logout
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- Welcome Section -->
    <div class="container mt-5">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Welcome <?php echo $_SESSION['user_name'];?>
            </h2>

            <p class="text-muted">
                Explore food, place orders, and enjoy.
            </p>

        </div>

        <!-- Quick Cards -->
        <div class="row g-4">

            <!-- Browse Menu -->
            <div class="col-md-6">
                <div class="card shadow border-0 h-100">

                    <div class="card-body text-center p-5">

                        <i class="fa-solid fa-bowl-food fa-3x mb-3"></i>

                        <h4 class="fw-bold">
                            Browse Menu
                        </h4>

                        <p>
                            View all approved food items.
                        </p>

                        <a href="menu.php" class="btn btn-warning fw-bold">
                            View Menu
                        </a>

                    </div>
                </div>
            </div>

            <!-- My Orders -->
            <div class="col-md-6">
                <div class="card shadow border-0 h-100">

                    <div class="card-body text-center p-5">

                        <i class="fa-solid fa-receipt fa-3x mb-3"></i>

                        <h4 class="fw-bold">
                            My Orders
                        </h4>

                        <p>
                            Track your food orders.
                        </p>

                        <a href="my_orders.php" class="btn btn-dark fw-bold">
                            View Orders
                        </a>

                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>