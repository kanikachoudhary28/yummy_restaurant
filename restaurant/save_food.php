<?php
session_start();
include('../config/db.php');

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Check login */
if (!isset($_SESSION['user_id'])) {
    echo "unauthorized";
    exit;
}

$getRestaurant = $conn->prepare("
    SELECT id
    FROM restaurant_details
    WHERE user_id = ?
");

$getRestaurant->execute([$_SESSION['user_id']]);

$restaurant = $getRestaurant->fetch(PDO::FETCH_ASSOC);

if (!$restaurant) {
    echo "restaurant_not_found";
    exit;
}

$restaurant_id = $restaurant['id'];

/* Get form data */
$food_name   = trim($_POST['food_name'] ?? '');
$price       = trim($_POST['price'] ?? '');
$description = trim($_POST['description'] ?? '');
$image_paths=[];
foreach ($_FILES['food_images']['name'] as $key => $img_name) {
    $img_temp=$_FILES['food_images']['tmp_name'][$key];
    $img_new=time().'_'.$key.'_'.$img_name;
  if(move_uploaded_file($img_temp, "../restaurant/uploads/".$img_new)){
    $image_paths[]=$img_new;
  }
  }
  if(empty($image_paths)){
    echo"upload_failed";
    exit;
  }
  $image=implode(',',$image_paths);
// $image = $_FILES['food_image']['name'];
// $temp_name = $_FILES['food_image']['tmp_name'];
// $image=time().'_'.$image;

// if(move_uploaded_file($temp_name, "../restaurant/uploads/".$image)){

//     // echo "uploaded";

// }else{

//     echo "upload_failed";
//     exit;
// }
/* Validation */
if (!$food_name || !$price ||!$image ||!$description) {
    echo "error";
    exit;
}

/* Insert food */
$stmt = $conn->prepare("
    INSERT INTO foods
    (restaurant_id, food_name, price,image, description, status)
    VALUES (?, ?, ?,?, ?, 'pending')
");

$result = $stmt->execute([
    $restaurant_id,
    $food_name,
    $price,
    $image,
    $description
]);
$food_id=$conn->lastInsertId();

/* If insert successful */
if ($result) {

    /* Fetch admin details */
    $adminStmt = $conn->query("
        SELECT name, email
        FROM users
        WHERE role = 'admin'
        LIMIT 1
    ");

    $admin = $adminStmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
        echo "admin_not_found";
        exit;
    }

    /* Send mail to admin */
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

         $mail->Username   = 'kanika.eligocs@gmail.com';
        $mail->Password   = 'rljcowvizgqnsopn';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom(
            'kanika.eligocs@gmail.com',
            'Yummy Restaurant'
        );

        $mail->addAddress(
            $admin['email'],
            $admin['name']
        );

        $mail->isHTML(true);

        $mail->Subject = "New Food Approval Request";

        $mail->Body = "
            <h3>Hello {$admin['name']},</h3>

            <p>A new food has been added by a restaurant.</p>

            <p><strong>Food Name:</strong> $food_name</p>
            <p><strong>Price:</strong> ₹$price</p>
            <p><strong>Description:</strong> $description</p>

            <p>Please login and review this food request.</p>
        ";

        $mail->send();

        echo "success";

    } catch (Exception $e) {
        echo "mail_error";
        exit;
    }

} else {
    echo "db_error";
}
?>