<?php
include('../restaurant/config/db.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../vendor/autoload.php';
date_default_timezone_set('Asia/Kolkata');
$error="";
$success="";
if(isset($_POST["email"])&&(!empty($_POST["email"]))){
    $email=$_POST["email"];
     $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error.="<p>Invalid email address please type a valid email address!</p>";
}else{
   $stmt=$conn->prepare("select * from users where email=?");
   $stmt->execute([$email]);
   $row =$stmt->fetch(PDO::FETCH_ASSOC);
   if(!$row){
 $success = "If the email is registered, a reset link will be sent.";
        } else {
            $token=bin2hex(random_bytes(32));
            $hashedToken=hash('sha256',$token);
            $expDate=date('Y-m-d H:i:s',strtotime('+10 minutes'));
            $del = $conn->prepare("DELETE FROM password_reset_temp WHERE `Key` = ?");
            $del->execute([$hashedToken]);
            $ins = $conn->prepare("INSERT INTO password_reset_temp (email, `key`, expDate) VALUES (?, ?, ?)");
            $ins->execute([$email, $hashedToken, $expDate]);
            $mail= new PHPMailer(true);
            try{
                $mail->isSMTP();
                $mail->Host='smtp.gmail.com';
                $mail->SMTPAuth=true;
                $mail->Username='kanika.eligocs@gmail.com';
                $mail->Password= 'rljcowvizgqnsopn';
                $mail->SMTPSecure='tls';
                $mail->Port=587;
                $mail->setFrom('kanika.eligocs@gmail.com', 'My Restaurant');
        $mail->addAddress($email);
        $mail->Subject = 'Password Reset Link';
        $mail->isHTML(true);
        $mail->Body = "
    <div style='font-family: Arial; max-width: 500px; margin: auto;'>
        <h2 style='color: #E65100;'>🍽️ My Restaurant</h2>
        <h3>Password Reset Request</h3>
        <p>You have requested to reset your password.</p>
        <p>Click the button below to reset your password:</p>
        <a href='http://localhost/php/restaurant/reset_password.php?key=$token' 
           style='background:#E65100; color:#fff; padding:12px 24px; 
                  text-decoration:none; border-radius:8px; display:inline-block;'>
            Reset Password
        </a>
        <p style='margin-top:20px; color:#999; font-size:13px;'>
            This link will expire in <strong>10 minutes</strong>.
        </p>
        <p style='color:#999; font-size:13px;'>
            If you did not request a password reset, please ignore this email.
        </p>
    </div>
";

$mail->send();
$success = "Password reset link has been sent to your email!";

} catch (Exception $e) {
    $error = "Email could not be sent. Please try again. Error: " . $mail->ErrorInfo;
}
        }
        }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
    body {
        background: #f5f5f5;
    }

    .card {
        border: none;
        border-radius: 12px;
    }

    .btn-primary {
        background: #E65100;
        border: none;
    }

    .btn-primary:hover {
        background: #BF360C;
    }

    .form-control:focus {
        border-color: #E65100;
        box-shadow: 0 0 0 3px rgba(230, 81, 0, 0.1);
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-4">
                <div class="card shadow-sm p-4">
                    <div class="text-center mb-3">
                        <span style="font-size:40px;">🍽️</span>
                        <h5 class="mt-2">Forget Password</h5>
                        <p class="text-muted small">Enter your email – we will send you a reset link</p>
                    </div>
                    <!-- Error Message -->
                    <?php if($error != ""): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle"></i>
                        <?= $error ?>
                    </div>
                    <?php endif; ?>

                    <!-- Success Message -->
                    <?php if($success != ""): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        <?= $success ?>
                    </div>
                    <?php endif; ?>
                    <form method="post" action="" name="reset">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="youremail@gmail.com"
                                    required />
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Sent Reset Link
                            </button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <a href="index.php" class="text-muted small text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Go back to login page
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>