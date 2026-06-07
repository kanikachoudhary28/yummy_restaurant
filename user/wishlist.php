<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['role'])||$_SESSION['role']!=='user'){
    header("Location:../index.php");
    exit;
}
$stmt=$conn->prepare("
SELECT wishlist.id,
wishlist.food_id,
foods.food_name,
foods.image,
foods.price,
foods.description,
users.name as restaurant_name 
FROM wishlist
JOIN foods ON wishlist.food_id = foods.id
JOIN users ON foods.restaurant_id = users.id 
WHERE wishlist.user_id = ?
");
$stmt->execute([$_SESSION['user_id']
]);
$items=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Wishlist</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

    <!-- PAGE -->

    <div class="container py-5">

        <!-- HEADING -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    My Wishlist <i class="bi bi-heart-fill text-danger"></i>
                </h2>

                <p class="text-muted mb-0">
                    Your saved favorite foods
                </p>

            </div>

        </div>

        <!-- EMPTY STATE -->

        <?php if(count($items) == 0){ ?>

        <div class="alert alert-danger text-center p-4 shadow-sm">

            <h4 class="fw-bold">
                Wishlist Empty
            </h4>

            <p class="mb-3">
                You have not added any food yet.
            </p>

            <a href="menu.php" class="btn btn-dark">
                Browse Menu
            </a>

        </div>

        <?php } ?>

        <!-- WISHLIST ITEMS -->

        <div class="row">

            <?php foreach($items as $item): ?>

            <div class="col-md-4 mb-4">

                <div class="card border-0 shadow-lg h-100 rounded-4 overflow-hidden">

                    <!-- IMAGE -->

                    <div class="position-relative">

                        <img src="../restaurant/uploads/<?php echo explode (',',$item['image'])[0]; ?>" class="card-img-top" height="240"
                            style="object-fit: cover;">

                        <!-- HEART -->

                        <button class="btn btn-light position-absolute top-0 end-0 m-3 rounded-circle shadow removeWishBtn"
    data-id="<?php echo $item['id']; ?>">
    <i class="bi bi-heart-fill text-danger"></i>
</button>

                    </div>

                    <!-- BODY -->

                    <div class="card-body d-flex flex-column">

                        <h4 class="fw-bold mb-3">
                            <?php echo $item['food_name']; ?>
                        </h4>

                        <p class="mb-2">
                            <strong>Restaurant:</strong>
                            <?php echo $item['restaurant_name']; ?>
                        </p>

                        <p class="mb-2">
                            <strong>Price:</strong>

                            <span class="text-success fw-bold">
                                ₹<?php echo $item['price']; ?>
                            </span>
                        </p>

                        <p class="text-muted flex-grow-1">
                            <?php echo $item['description']; ?>
                        </p>

                        <!-- BUTTONS -->

                        <div class="d-flex gap-2 mt-3">

                            <!-- Add to Cart button -->
                            <button class="btn btn-warning w-100 addCartBtn" data-id="<?php echo $item['food_id']; ?>">
                                <i class="bi bi-cart-plus-fill"></i>
                                Add To Cart
                            </button>

                            <!-- Remove Wishlist button -->
                          
<button class="btn btn-outline-danger removeWishBtn" 
    data-id="<?php echo $item['id']; ?>">
    <i class="bi bi-trash-fill"></i>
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