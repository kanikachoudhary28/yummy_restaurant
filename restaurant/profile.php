<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM restaurant_details WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurant Profile</title>

    <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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

        <!-- MOBILE TOGGLE -->

        <button class="navbar-toggler"
        type="button"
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


                <li class="nav-item">

                    <a href="profile.php"
                    class="btn btn-warning fw-bold text-dark">

                        <i class="bi bi-person-circle"></i>
                        Profile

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

<!-- PROFILE FORM -->

<div class="container d-flex justify-content-center align-items-center py-5">

    <div class="card shadow-lg border-0 rounded-4 p-4"
    style="width: 100%; max-width: 650px;">

        <!-- HEADING -->

        <div class="text-center mb-4">

            <h2 class="fw-bold">
                Restaurant Profile
            </h2>

            <p class="text-muted mb-0">
                Complete your restaurant details
            </p>

        </div>

        <!-- MESSAGE -->

        <div id="msg"></div>

        <!-- FORM -->

        <form id="profileForm">

            <!-- OWNER NAME -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Owner Name
                </label>

                <input type="text"
                name="owner_name"
                class="form-control form-control-lg"
                placeholder="Enter owner name">

            </div>

            <!-- PHONE -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Phone
                </label>

                <input type="text"
                name="phone"
                class="form-control form-control-lg"
                placeholder="Enter phone number">

            </div>

            <!-- ADDRESS -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Address
                </label>

                <textarea
                name="address"
                rows="3"
                class="form-control"
                placeholder="Enter restaurant address"></textarea>

            </div>

            <!-- OPENING TIME -->

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Opening Time
                    </label>

                    <input type="time"
                    name="opening_time"
                    class="form-control form-control-lg">

                </div>

                <!-- CLOSING TIME -->

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Closing Time
                    </label>

                    <input type="time"
                    name="closing_time"
                    class="form-control form-control-lg">

                </div>

            </div>

            <!-- DESCRIPTION -->

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Description
                </label>

                <textarea
                name="description"
                rows="4"
                class="form-control"
                placeholder="Write about your restaurant"></textarea>

            </div>

            <!-- BUTTON -->

            <button type="submit"
            class="btn btn-warning w-100 fw-bold py-2">

                <i class="bi bi-check-circle-fill"></i>
                Save Profile

            </button>

        </form>

    </div>

</div>

<!-- JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script src="/php/restaurant/assets/custom.js"></script>

</body>
</html>