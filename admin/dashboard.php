<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
include('../admin/dashboard-stats.php');
$count = $conn->query(
    "SELECT COUNT(*) 
     FROM foods
     WHERE status = 'pending'"
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yummy!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
                        <a href="approvals.php" class="btn btn-outline-light 
              position-relative">
                            <i class="fa-solid fa-bell"></i>
                            <?php if($count > 0): ?>
                            <span class="position-absolute 
                     top-0 start-100 
                     translate-middle 
                     badge rounded-pill 
                     bg-danger">
                                <?php echo $count; ?>
                            </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="btn btn-danger fw-bold">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Add Restaurant Modal -->
    <div class="modal fade" id="addRestaurantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-utensils me-2 text-warning"></i>Add Restaurant
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <div id="formMsg"></div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Restaurant Name</label>
                        <input type="text" id="restName" class="form-control" placeholder="e.g. Pizza Palace">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" id="restEmail" class="form-control" placeholder="restaurant@email.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" id="restPassword" class="form-control" placeholder="abc@123">

                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning fw-bold text-dark" id="addRestBtn">
                        <i class="fa-solid fa-plus me-1"></i>Add Restaurant
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="container mt-5">
        <div class="mb-4">
            <h2 class="fw-bold">
                <i class="fa-solid fa-user-shield me-2 text-warning"></i> Welcome <?php echo $_SESSION['user_name'];?>
            </h2>
            <p class="text-muted">Manage restaurants, approvals, and users from here.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body text-center p-4">
                        <i class="fa-solid fa-store fa-3x mb-3"></i>
                        <h5 class="card-title fw-bold">Total Restaurants</h5>
                        <h2 class="fw-bold"><?php echo $total_restaurants; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body text-center p-4">
                        <i class="fa-solid fa-clock fa-3x mb-3"></i>
                        <h5 class="card-title fw-bold">Pending Approvals</h5>
                        <h2 class="fw-bold"><?php echo $pending_approvals;?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body text-center p-4">
                        <i class="fa-solid fa-users fa-3x mb-3"></i>
                        <h5 class="card-title fw-bold">Total Users</h5>
                        <h2 class="fw-bold"><?php echo $total_users; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/php/restaurant/assets/custom.js"></script>
</body>

</html>