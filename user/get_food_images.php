<?php
include('../config/db.php');

$food_id = $_POST['food_id'];

$stmt = $conn->prepare("SELECT image FROM foods WHERE id = ?");
$stmt->execute([$food_id]);
$food = $stmt->fetch(PDO::FETCH_ASSOC);

$images = explode(',', $food['image']);

// Carousel HTML
echo '<div id="foodCarousel" class="carousel slide" data-bs-ride="carousel">

    <!-- Dots -->
    <div class="carousel-indicators">';

foreach ($images as $key => $img) {
    $active = $key === 0 ? 'active' : '';
    echo '<button type="button" data-bs-target="#foodCarousel" 
            data-bs-slide-to="' . $key . '" 
            class="' . $active . '"></button>';
}

echo '</div>

    <!-- Images -->
    <div class="carousel-inner">';

foreach ($images as $key => $img) {
    $active = $key === 0 ? 'active' : '';
    echo '<div class="carousel-item ' . $active . '">
        <img src="../restaurant/uploads/' . trim($img) . '" 
            class="d-block w-100 rounded"
            style="height:350px;object-fit:contain;background:white;">
    </div>';
}

echo '</div>

    <!-- Prev Button -->
    <button class="carousel-control-prev" type="button" 
        data-bs-target="#foodCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <!-- Next Button -->
    <button class="carousel-control-next" type="button" 
        data-bs-target="#foodCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>';
?>