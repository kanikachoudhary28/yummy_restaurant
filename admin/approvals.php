<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
$stmt = $conn->prepare("
    SELECT foods.*, users.name AS restaurant_name
    FROM foods
    JOIN users ON foods.restaurant_id = users.id
    WHERE foods.status = 'pending'
");
$stmt->execute();

$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Food Approvals</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJSqp7zjEN5SQwX_ftjoDA9MOdyuZUzNJg-Q&s"
                    width="45" height="45" class="rounded">
                <span class="fw-bold fs-4">Yummy!</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto align-items-center gap-3">

                    <li class="nav-item">
                        <a href="dashboard.php" class="btn btn-warning text-dark fw-bold">
                            <i class="fa-solid fa-gauge-high me-2"></i>Dashboard
                        </a>
                    </li>


                    <li class="nav-item">
                        <button class="btn btn-warning text-dark fw-bold" data-bs-toggle="modal"
                            data-bs-target="#addRestaurantModal">
                            <i class="fa-solid fa-utensils me-2"></i>Add Restaurant
                        </button>
                    </li>
                    <li class="nav-item">
                        <a href="../logout.php" class="btn btn-danger fw-bold">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                        </a>
                    </li>
            </div>
        </div>
    </nav>
    <div class="container-fluid">
        <h2 class="fw-bold mb-4 mt-4">
            Pending Food Approvals
        </h2>

        <div class="row">

            <?php foreach($foods as $food): ?>

            <div class="col-md-4 mb-4">

                <div class="card shadow h-100">

                    <img src="../restaurant/uploads/<?php echo explode(',',$food['image'])[0]; ?>" class="card-img-top"
                        height="250" style="object-fit: cover;">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?php echo $food['food_name']; ?>
                        </h5>

                        <p class="mb-1">
                            <strong>Restaurant:</strong>
                            <?php echo $food['restaurant_name']; ?>
                        </p>

                        <p class="mb-1">
                            <strong>Price:</strong>
                            ₹<?php echo $food['price']; ?>
                        </p>

                        <p class="card-text">
                            <?php echo $food['description']; ?>
                        </p>

                    </div>

                    <div class="card-footer bg-white border-0">

                        <a href="update-food-status.php?id=<?php echo $food['id']; ?>&status=approved"
                            class="btn btn-success w-100 mb-2">
                            Approve
                        </a>

                        <a href="update-food-status.php?id=<?php echo $food['id']; ?>&status=rejected"
                            class="btn btn-danger w-100">
                            Reject
                        </a>

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

        </div>
    </div>
    
</body>

</html>