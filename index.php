<?php


session_start();

if(isset($_SESSION['user_id'])){

    if($_SESSION['role'] == 'admin'){

        header("Location: /php/restaurant/admin/dashboard.php");
exit;
    }

    else if($_SESSION['role'] == 'restaurant'){

        header("Location: /php/restaurant/restaurant/dashboard.php");
exit;
    }

    else{

        header("Location: /php/restaurant/user/home.php");
exit;
    }
}
?>
<?php include 'includes/header.php'; ?>
<div id="carouselExampleAutoplaying" class="carousel slide mb-0" data-bs-ride="carousel">
  <div class="carousel-inner">

    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="https://img.freepik.com/free-photo/top-view-fast-food-mix-mozzarella-sticks-club-sandwich-hamburger-mushroom-pizza-caesar-shrimp-salad-french-fries-ketchup-mayo-cheese-sauces-table_141793-3998.jpg" 
           class="d-block w-100" 
           style="height: 500px; object-fit: cover;" 
           alt="Food 1">
      <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
        <h1 class="fw-bold display-4">Taste the Best Food in Town 🍕</h1>
        <p class="fs-5">Discover amazing dishes from top restaurants near you</p>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="https://png.pngtree.com/thumb_back/fh260/background/20231008/pngtree-assorted-fast-food-varieties-displayed-on-a-textured-gray-table-image_13609478.png" 
           class="d-block w-100" 
           style="height: 500px; object-fit: cover;" 
           alt="Food 2">
      <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
        <h1 class="fw-bold display-4">Fresh & Delicious Every Day 🍔</h1>
        <p class="fs-5">Handpicked restaurants with the finest quality food</p>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="https://c4.wallpaperflare.com/wallpaper/635/1016/888/food-indian-food-meal-wallpaper-preview.jpg" 
           class="d-block w-100" 
           style="height: 500px; object-fit: cover;" 
           alt="Food 3">
      <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
        <h1 class="fw-bold display-4">Authentic Indian Flavors 🍛</h1>
        <p class="fs-5">Experience the rich taste of traditional Indian cuisine</p>
      </div>
    </div>

  </div>

  <!-- Prev Next Buttons -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>
<?php include '../restaurant/includes/footer.php'; ?>