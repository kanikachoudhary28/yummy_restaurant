<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'restaurant') {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Add Food</title>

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

        <!-- TOGGLER -->

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- NAV ITEMS -->

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav ms-auto align-items-center gap-2">

                <!-- Dashboard -->

                <li class="nav-item">
                        <a href="../restaurant/dashboard.php" class="btn btn-warning fw-bold">
                            <i class="fa-solid fa-gauge-high me-2"></i>
                            Dashboard
                        </a>
                    </li>

                <!-- Add Food -->

                <li class="nav-item">
                        <a href="add_food.php" class="btn btn-warning text-dark fw-bold">
                            <i class="bi bi-plus-circle-fill "></i> Add Food
                        </a>
</li>

                <!-- Profile -->

                <li class="nav-item">

                    <a href="profile.php" class="btn btn-warning text-dark fw-bold">
       <i class="bi bi-person-circle fs-5"></i> Profile

                    </a>

                </li>

                <!-- Logout -->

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

<!-- PAGE CONTENT -->

<div class="container d-flex justify-content-center align-items-center py-5"
style="min-height: 85vh;">

    <div class="card shadow-lg border-0 rounded-4 p-4"
    style="width: 100%; max-width: 500px;">

        <h2 class="fw-bold mb-4">
            Add Food
        </h2>

        <div id="foodMsg"></div>

        <form id="foodForm"
        method="POST"
        enctype="multipart/form-data">

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Food Name
                </label>

                <input type="text"
                name="food_name"
                id="food_name"
                class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Price
                </label>

                <input type="number"
                name="price"
                id="price"
                class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Food Image
                </label>

                <input type="file"
                id="food_image"
                name="food_image[]"
                class="form-control" multiple>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Description
                </label>

                <textarea
                name="description"
                id="description"
                rows="3"
                class="form-control"></textarea>

            </div>

            <button type="button"
            id="saveFoodBtn"
           class="btn btn-warning w-100 fw-bold">

                <i class="bi bi-plus-circle-fill"></i>
                Add Food

            </button>

        </form>

    </div>

</div>

<!-- JS -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/custom.js"></script>

</body>
</html>