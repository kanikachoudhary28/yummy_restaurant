<?php
include('../restaurant/config/db.php');
$error="";
$success="";
$valid=false;
$key="";
if(isset($_GET['key'])&&!empty($_GET['key'])){
    $key=$_GET['key'];
    $hashedToken = hash('sha256', $key);
    $stmt=$conn->prepare("select * from password_reset_temp where `key`=? AND expDate>NOW()");
    $stmt->execute([$hashedToken]);
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    if($row){
        $valid=true;
    }else{
        $error="Link is invalid or has expired. Please try again.";
    }
}else{
    $error="Invalid link.";
}
if($_SERVER['REQUEST_METHOD']=='POST'&& isset($_POST['key'])){
    $key=$_POST['key'];
    $new_password=$_POST['new_password'];
    $confirm_password=$_POST['confirm_password'];
    if($new_password!==$confirm_password){
        $error="Both passwords do not match!";
        $valid=true;
    }
    elseif(strlen($new_password) < 6){
        $error = "Password must be at least 6 characters!";
        $valid = true; 
    }
    else {
        // Token CHECK AGAIN
        $stmt = $conn->prepare("SELECT * FROM password_reset_temp WHERE `key` = ? AND expDate > NOW()");
        $stmt->execute([$hashedToken]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$row){
            $error = "Link has expired. Please try again.";
        } else {
            // Password hash 
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);

            // Users table update 
            $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $update->execute([$hashed, $row['email']]);

            // Token delete 
            $delete = $conn->prepare("DELETE FROM password_reset_temp WHERE `key` = ?");
            $delete->execute([$key]);

            $success = "Password  has been reset successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .card { border: none; border-radius: 12px; }
        .btn-primary { background: #E65100; border: none; }
        .btn-primary:hover { background: #BF360C; }
        .form-control:focus { 
            border-color: #E65100; 
            box-shadow: 0 0 0 3px rgba(230,81,0,0.1); 
        }
    </style>
</head>
<body>
    <body>
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <div class="text-center mb-3">
                    <span style="font-size:40px;">🍽️</span>
                    <h5 class="mt-2">Reset Password</h5>
                    <p class="text-muted small">Enter your new password</p>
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
                    <div class="d-grid mt-2">
                        <a href="index.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Go to Login
                        </a>
                    </div>

                <!-- Reset Form -->
                <?php elseif($valid): ?>
                    <form method="post" action="">
                        <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    name="new_password"
                                    class="form-control"
                                    placeholder="Enter new password"
                                    minlength="6"
                                    required
                                />
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input
                                    type="password"
                                    name="confirm_password"
                                    class="form-control"
                                    placeholder="Confirm your password"
                                    minlength="6"
                                    required
                                />
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Reset Password
                            </button>
                        </div>
                    </form>

                <!-- Invalid Link -->
                <?php else: ?>
                    <div class="d-grid">
                        <a href="forgot_password.php" class="btn btn-primary">
                            <i class="bi bi-arrow-repeat"></i> Try Again
                        </a>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-3">
                    <a href="index.php" class="text-muted small text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Back to Login
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
</body>
</html>