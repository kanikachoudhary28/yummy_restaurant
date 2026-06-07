<?php

session_start();
include('../config/db.php');

/* CHECK LOGIN */

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'restaurant') {

    header("Location: ../index.php");
    exit;
}

/* GET RESTAURANT ID */

$user_id = $_SESSION['user_id'];

$getRestaurant = $conn->prepare("

    SELECT id
    FROM restaurant_details
    WHERE user_id = ?

");

$getRestaurant->execute([
    $user_id
]);

$restaurant = $getRestaurant->fetch(PDO::FETCH_ASSOC);

$restaurant_id = $restaurant['id'];

/* FETCH ONLY THIS RESTAURANT FOODS */

$stmt = $conn->prepare("

    SELECT *
    FROM foods
    WHERE restaurant_id = ?
    ORDER BY id DESC

");

$stmt->execute([
    $restaurant_id
]);

$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Menu</title>

    <!-- Bootstrap -->

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container">

        <!-- LOGO -->

       <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJSqp7zjEN5SQwX_ftjoDA9MOdyuZUzNJg-Q&s"
                    width="45" height="45" class="rounded">
                <span class="fw-bold fs-4">Yummy!</span>
            </a>


        <!-- TOGGLE -->

        <button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarContent">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- NAV ITEMS -->

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav ms-auto align-items-center gap-2">

                

                    <li class="nav-item">
                        <a href="../restaurant/dashboard.php" class="btn btn-warning fw-bold">
                            <i class="fa-solid fa-gauge-high me-2"></i>
                            Dashboard
                        </a>
                    </li>

                

                <li class="nav-item">

                    <a href="menu.php"
                    class="btn btn-warning fw-bold text-dark">

                        <i class="bi bi-grid-fill"></i>
                        My Menu

                    </a>

                </li>

                <li class="nav-item">
                        <a href="add_food.php" class="btn btn-warning text-dark fw-bold">
                            <i class="bi bi-plus-circle-fill "></i> Add Food
                        </a>
</li>

                <li class="nav-item">

                    <a href="../logout.php"
                    class="btn btn-outline-light">

                        <i class="bi bi-box-arrow-right"></i>
                        Logout

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- PAGE -->

<div class="container py-5">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                My Menu
            </h2>

            <p class="text-muted mb-0">
                Manage your restaurant foods
            </p>

        </div>

        <a href="add_food.php"
        class="btn btn-warning fw-bold">

            <i class="bi bi-plus-circle-fill"></i>
            Add Food

        </a>

    </div>

    <!-- EMPTY STATE -->

    <?php if(count($foods) == 0){ ?>

        <div class="alert alert-danger text-center p-5 shadow-sm">

            <h4 class="fw-bold">
                No Food Added
            </h4>

            <p class="mb-3">
                Start by adding your first food item.
            </p>

            <a href="add_food.php"
            class="btn btn-dark">

                Add Food

            </a>

        </div>

    <?php } ?>

    <!-- FOOD CARDS -->

    <div class="row">

        <?php foreach($foods as $food): ?>

        <div class="col-md-4 mb-4">

            <div class="card border-0 shadow-lg h-100 rounded-4 overflow-hidden">

                <!-- IMAGE -->

                <img
                src="uploads/<?php echo explode(',', $food['image'])[0]; ?>"
                class="card-img-top"
                height="240"
                style="object-fit: cover;">

                <!-- BODY -->

                <div class="card-body d-flex flex-column">

                    <!-- FOOD NAME -->

                    <h4 class="fw-bold mb-2">

                        <?php echo $food['food_name']; ?>

                    </h4>

                    <!-- PRICE -->

                    <h5 class="text-success fw-bold mb-3">

                        ₹<?php echo $food['price']; ?>

                    </h5>

                    <!-- DESCRIPTION -->

                    <p class="text-muted flex-grow-1">

                        <?php echo $food['description']; ?>

                    </p>

                    <!-- STATUS -->

                    <div class="mb-3">

                        <?php if($food['status'] == 'approved'){ ?>

                            <span class="badge bg-success px-3 py-2">

                                Approved

                            </span>

                        <?php } elseif($food['status'] == 'pending'){ ?>

                            <span class="badge bg-warning text-dark px-3 py-2">

                                Pending

                            </span>

                        <?php } else { ?>

                            <span class="badge bg-danger px-3 py-2">

                                Rejected

                            </span>

                        <?php } ?>

                    </div>

                    <!-- ACTION BUTTONS -->

                    <div class="d-flex gap-2">

                        <a href="edit_food.php?id=<?php echo $food['id']; ?>"
                        class="btn btn-primary w-100">

                            <i class="bi bi-pencil-fill"></i>
                            Edit

                        </a>

                        <button
                        class="btn btn-danger w-100 deleteFoodBtn"
                        data-id="<?php echo $food['id']; ?>">

                            <i class="bi bi-trash-fill"></i>
                            Delete

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

<!-- JS -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/custom.js"></script>

</body>
</html>