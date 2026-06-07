<?php

session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];

$food_id = $_POST['food_id'];

$food_name = $_POST['food_name'];

$price = $_POST['price'];

$description = $_POST['description'];

/* GET RESTAURANT */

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
$getOldImage = $conn->prepare("
    SELECT image 
    FROM foods 
    WHERE id = ? AND restaurant_id = ?
");
$getOldImage->execute([$food_id, $restaurant_id]);
$old_food_data = $getOldImage->fetch(PDO::FETCH_ASSOC);

// Purani images ki string yahan se milegi
$old_images_string = $old_food_data ? $old_food_data['image'] : '';
/* IMAGE */

$imageQuery = "";

$params = [
    $food_name,
    $price,
    $description
];

/* IF NEW IMAGE */
if(isset($_FILES['food_image']) && !empty($_FILES['food_image']['name'][0])){
    
    // 1. Database se aayi hui purani images ko pehle hi array mein daal dein
    // Note: $food['image'] aapki select query se aaya hua data hona chahiye
    $uploaded_images = []; 
    
    if(!empty($old_images_string)){
        $uploaded_images = explode(",", $old_images_string);
    }
    // loop chalayein jitni bhi images upload hui hain unpar
    foreach($_FILES['food_image']['name'] as $key => $val){
        
        // Agar file name empty nahi hai tabhi process karein
        if(!empty($_FILES['food_image']['name'][$key])){
            $image_name = $_FILES['food_image']['name'][$key];
            $tmp_name   = $_FILES['food_image']['tmp_name'][$key];
            
            // Naya unique naam banayein
            $unique_image_name = time() . '_' . $image_name;
            $target_path = "uploads/" . $unique_image_name;

            // File ko folder mein move karein
            if(move_uploaded_file($tmp_name, $target_path)){
                // Nayi image ko PURANI images wale array ke aage ADD kar rahe hain
                $uploaded_images[] = $unique_image_name;
            }
        }
    }

    // Agar array ab khali nahi hai (chahe purani ho ya nayi images)
    if(!empty($uploaded_images)){
        // Sabhi purani + nayi images ko comma (,) se jodkar string banayein
        $images_string = implode(",", $uploaded_images);

        // Aapka SQL query logic
        $imageQuery = ", image = ?";
        $params[] = $images_string; 
    }
}

/* UPDATE */

$query = "

UPDATE foods

SET

food_name = ?,
price = ?,
description = ?

$imageQuery

WHERE id = ?
AND restaurant_id = ?

";

$params[] = $food_id;
$params[] = $restaurant_id;

$stmt = $conn->prepare($query);

$result = $stmt->execute($params);

if($result){

    echo "success";

}else{

    echo "error";
}
?>