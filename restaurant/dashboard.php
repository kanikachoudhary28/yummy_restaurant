<?php 
session_start();                       
include('../config/db.php');

if (!isset($_SESSION['role']) || 
    $_SESSION['role'] !== 'restaurant') {
    header("Location: ../index.php");
    exit;
}

$restaurant = $conn->prepare(
    "SELECT id FROM restaurant_details 
     WHERE user_id = ?"
);
$restaurant->execute([$_SESSION['user_id']]);
$rest = $restaurant->fetch(PDO::FETCH_ASSOC);

if(!$rest){
    header("Location:profile.php");
    exit;
}
$restaurant_id = $rest['id'];
// var_dump($_SESSION['user_id']);
// var_dump($rest);
// exit;

// Bell Count
$count = $conn->prepare(
    "SELECT COUNT(*) 
     FROM foods 
     WHERE restaurant_id = ? 
     AND status != 'pending'"
);
$count->execute([$restaurant_id]);
$nCount = $count->fetchColumn();

// Approved Items
$approvedQuery = $conn->prepare(
    "SELECT food_name FROM foods 
    WHERE restaurant_id = ? 
     AND status = 'approved'"
);
$approvedQuery->execute([$restaurant_id]);
$approvedItems = $approvedQuery->fetchAll(PDO::FETCH_ASSOC);
// echo "<pre>";
// print_r($approvedItems);
// echo "</pre>";
// exit;
// Rejected Items
$rejectedQuery = $conn->prepare(
    "SELECT food_name FROM foods
     WHERE restaurant_id = ? 
     AND status = 'rejected'"
);
$rejectedQuery->execute([$restaurant_id]);
$rejectedItems = $rejectedQuery->fetchAll(PDO::FETCH_ASSOC);
include 'restaurant-stats.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yummy!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJSqp7zjEN5SQwX_ftjoDA9MOdyuZUzNJg-Q&s"
                    width="45" height="45" class="rounded">
                <span class="fw-bold fs-4">Yummy!</span>
            </a>

            <!-- Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto align-items-center gap-3">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="dashboard.php" class="btn btn-warning text-dark fw-bold">
                            <i class="fa-solid fa-gauge-high me-2"></i>Dashboard
                        </a>
                    </li>

                    <!-- Add Food -->
                    <li class="nav-item">
                        <a href="add_food.php" class="btn btn-warning text-dark fw-bold">
                            <i class="fa-solid fa-utensils me-2"></i>Add Food
                        </a>
                    </li>

                    <!-- Menu -->
                    <li class="nav-item">
                        <a href="menu.php" class="btn btn-outline-light fw-bold">
                          <i class="fa-solid fa-bowl-food me-2"></i>Menu
                        </a>
                    </li>
                     <li class="nav-item">
    <a href="profile.php" class="btn btn-warning text-dark fw-bold">
        <i class="fa-solid fa-user-gear me-2"></i>Profile
    </a>
</li>
<li class="nav-item">
    <button class="btn btn-outline-light 
              position-relative"
            data-bs-toggle="modal"
            data-bs-target="#notifModal">
   
        <i class="fa-solid fa-bell"></i>
        
        <?php if($nCount > 0): ?>
        <span class="position-absolute 
                     top-0 start-100 
                     translate-middle 
                     badge rounded-pill 
                     bg-danger">
            <?php echo $nCount; ?>
        </span>
        <?php endif; ?>
        
    </button>

</li>
                    <!-- Logout -->
                    <li class="nav-item">
                        <a href="../logout.php" class="btn btn-danger fw-bold">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <div class="modal fade" id="notifModal">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">
                    <i class="fa-solid fa-bell me-2"></i>
                    Notifications
                </h5>
                <button type="button" 
                        class="btn-close btn-close-white" 
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <?php if($nCount == 0): ?>
                <p class="text-muted text-center">
                    No notification!
                </p>
                <?php endif; ?>

                <?php foreach($approvedItems as $item): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-check me-2"></i>
                    <?php echo $item['food_name']; ?>
                    — Approved!
                </div>
                <?php endforeach; ?>

                <?php foreach($rejectedItems as $item): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-x me-2"></i>
                    <?php echo $item['food_name']; ?>
                    — Rejected!
                </div>
                <?php endforeach; ?>

            </div>

        </div>
    </div>
</div>
    <div class="container mt-5">

    <!-- Welcome Section -->
    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="fa-solid fa-store me-2"></i>
             Welcome <?php echo $_SESSION['user_name'];?>
        </h2>
        <p class="text-muted">
            Manage your food items, orders, and menu from your dashboard.
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4">

        <!-- Total Foods -->
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <i class="fa-solid fa-bowl-food fa-3x mb-3"></i>
                    <h5 class="fw-bold">Total Foods</h5>
                    <h3 class="fw-bold"><?php echo $total_foods; ?></h3>
                </div>
            </div>
        </div>

        <!-- Pending Foods -->
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <i class="fa-solid fa-clock fa-3x mb-3"></i>
                    <h5 class="fw-bold">Pending Foods</h5>
                    <h3 class="fw-bold"><?php echo $pending_foods; ?></h3>
                </div>
            </div>
        </div>

        <!-- Approved Foods -->
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <i class="fa-solid fa-circle-check fa-3x mb-3"></i>
                    <h5 class="fw-bold">Approved Foods</h5>
                    <h3 class="fw-bold"><?php echo $approved_foods; ?></h3>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <i class="fa-solid fa-cart-shopping fa-3x mb-3"></i>
                    <h5 class="fw-bold">Rejected Foods</h5>
                    <h3 class="fw-bold"><?php echo $rejected_foods; ?></h3>
                </div>
            </div>
        </div>

    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>