<?php
session_start();session_start();

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? '';
$status = $_GET['status'] ?? '';

if (!$id || !$status) {
    exit("Invalid request");
}

$stmt = $conn->prepare("
    UPDATE foods
    SET status = ?
    WHERE id = ?
");

$result = $stmt->execute([$status, $id]);

if($result){
 /* get restaurant details + food name */
    $foodStmt = $conn->prepare("
        SELECT foods.food_name, users.name, users.email
        FROM foods
        JOIN users ON foods.restaurant_id = users.id
        WHERE foods.id = ?
    ");

    $foodStmt->execute([$id]);

    $foodData = $foodStmt->fetch(PDO::FETCH_ASSOC);
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
   $mail->Username   = 'kanika.eligocs@gmail.com';
        $mail->Password   = 'rljcowvizgqnsopn';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('kanika.eligocs@gmail.com', 'Yummy Restaurant');

        $mail->addAddress(
            $foodData['email'],
            $foodData['name']
        );

        $mail->isHTML(true);

        /* approve mail */
        if ($status === "approved") {

            $mail->Subject = "Food Approved";

            $mail->Body = "
                <h3>Hello {$foodData['name']},</h3>
                <p>Your food 
                <strong>{$foodData['food_name']}</strong> 
                has been approved by admin.</p>

                <p>It is now visible to users.</p>
            ";

        } 
        /* reject mail */
        else {

            $mail->Subject = "Food Rejected";

            $mail->Body = "
                <h3>Hello {$foodData['name']},</h3>
                <p>Your food 
                <strong>{$foodData['food_name']}</strong> 
                has been rejected by admin.</p>
            ";
        }

        $mail->send();

    } catch (Exception $e) {
        echo "Mail Error: " . $mail->ErrorInfo;
        exit;
    }

    /* redirect back */
    header("Location: approvals.php");
    exit;

} else {

    print_r($stmt->errorInfo());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Food Approvals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="fw-bold mb-4">Pending Food Approvals</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Restaurant</th>
                <th>Food Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($foods as $food): ?>

            <tr>
                <td><?php echo $food['restaurant_name']; ?></td>
                <td><?php echo $food['food_name']; ?></td>
                <td><?php echo $food['price']; ?></td>
                <td><?php echo $food['description']; ?></td>

                <td>
                    <a href="update-food-status.php?id=<?php echo $food['id']; ?>&status=approved"
                       class="btn btn-success btn-sm">
                        Approve
                    </a>

                    <a href="update-food-status.php?id=<?php echo $food['id']; ?>&status=rejected"
                       class="btn btn-danger btn-sm">
                        Reject
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

        </tbody>
    </table>

</div>

</body>
</html>