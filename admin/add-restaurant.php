
<?php
session_start();
require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include('../config/db.php');

if (!isset($_SESSION['role']) || 
    $_SESSION['role'] !== 'admin') {
    echo 'unauthorized';
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$name || !$email || !$password) {
    echo 'error';
    exit;
}

// $check = $conn->prepare(
//     "SELECT id FROM users WHERE email = ?"
// );
// $check->execute([$email]);
// if ($check->fetch()) {
//     echo 'exists';
//     exit;
// }

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt   = $conn->prepare(
    "INSERT INTO users 
     (name, email, password, role) 
     VALUES (?, ?, ?, 'restaurant')"
);
$stmt->execute([$name, $email, $hashed]);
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
    $mail->addAddress($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'Restaurant Account Created';

    $mail->Body = "
        <h3>Hello $name,</h3>
        <p>Your restaurant account has been created by admin.</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Password:</strong> $password</p>
        <p>Please login and complete your profile.</p>
    ";

    $mail->send();

} catch (Exception $e) {
    echo 'mail_error';
    exit;
}
echo'success';
?>