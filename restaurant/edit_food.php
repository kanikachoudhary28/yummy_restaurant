<?php

session_start();
include('../config/db.php');

/* CHECK LOGIN */

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'restaurant') {

    header("Location: ../index.php");
    exit;
}

/* GET FOOD ID */
if(!isset($_GET['id'])){

    echo "Invalid Request";
    exit;
}

$food_id = $_GET['id'];

/* GET USER ID */

$user_id = $_SESSION['user_id'];

/* GET RESTAURANT ID */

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
// echo "Session User ID = " . $_SESSION['user_id'] . "<br>";
// echo "Restaurant ID = " . $restaurant_id . "<br>";
// echo "Food ID = " . $food_id;
// exit;
// echo "Food ID = ".$food_id;
// echo "<br>";

// echo "Restaurant ID = ".$restaurant_id;
// exit;

/* GET ONLY OWN FOOD */

$stmt = $conn->prepare("

    SELECT *

    FROM foods

    WHERE id = ?

");

$stmt->execute([
    $food_id,
]);

$food = $stmt->fetch(PDO::FETCH_ASSOC);

/* FOOD NOT FOUND */

if(!$food){

    echo "Food not found";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Food</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJSqp7zjEN5SQwX_ftjoDA9MOdyuZUzNJg-Q&s"
                    width="45" height="45" class="rounded">
                <span class="fw-bold fs-4">Yummy!</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="d-flex gap-2">

                <a href="dashboard.php" class="btn btn-outline-light">

                    Dashboard

                </a>

                <a href="menu.php" class="btn btn-warning fw-bold">

                    My Menu

                </a>

                <a href="../logout.php" class="btn btn-danger">

                    Logout

                </a>

            </div>

        </div>

    </nav>

    <!-- FORM -->

    <div class="container d-flex justify-content-center align-items-center py-5">

        <div class="card shadow-lg border-0 rounded-4 p-4" style="width:100%; max-width:600px;">

            <!-- HEADING -->

            <div class="text-center mb-4">

                <h2 class="fw-bold">
                    Edit Food
                </h2>

                <p class="text-muted">
                    Update your food details
                </p>

            </div>

            <!-- MESSAGE -->

            <div id="msg"></div>

            <!-- FORM -->

            <form id="editFoodForm" enctype="multipart/form-data">

                <!-- HIDDEN ID -->

                <input type="hidden" id="food_id" value="<?php echo $food['id']; ?>">

                <!-- FOOD NAME -->

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Food Name
                    </label>

                    <input type="text" id="food_name" class="form-control form-control-lg"
                        value="<?php echo $food['food_name']; ?>">

                </div>

                <!-- PRICE -->

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Price
                    </label>

                    <input type="number" id="price" class="form-control form-control-lg"
                        value="<?php echo $food['price']; ?>">

                </div>

               <!-- CURRENT IMAGE -->
<div class="mb-3">
    <label class="form-label fw-semibold">Current Images</label>
    <div class="d-flex gap-2 flex-wrap">
        <?php 
        $current_images = explode(',', $food['image']);
        foreach($current_images as $img): ?>
            <img src="uploads/<?php echo trim($img); ?>" 
                width="100" height="100"
                style="object-fit:cover;border-radius:8px;">
        <?php endforeach; ?>
    </div>
</div>

                <!-- NEW IMAGE -->
<div class="mb-3">
    <label class="form-label fw-semibold">Change Images (Multiple)</label>
    <input type="file" id="food_image" class="form-control" multiple>
    <small class="text-muted">Leave it blank if you aren't changing it.</small>
</div>

                <!-- DESCRIPTION -->

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Description
                    </label>

                    <textarea id="description" rows="4"
                        class="form-control"><?php echo $food['description']; ?></textarea>

                </div>

                <!-- BUTTON -->

                <button type="button" id="updateFoodBtn" class="btn btn-warning w-100 fw-bold py-2">

                    <i class="bi bi-check-circle-fill"></i>

                    Update Food

                </button>

            </form>

        </div>

    </div>

    <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../assets/custom.js">
    </script>

</body>

</html>