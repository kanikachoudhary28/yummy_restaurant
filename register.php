<?php
include('../restaurant/config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname        = $_POST['fullName'] ?? '';
    $email           = $_POST['email'] ?? '';
    $password        = $_POST['password'] ?? '';
    $confirmpassword = $_POST['confirm_password'] ?? '';

    if (empty($fullname) || empty($email) || empty($password) || empty($confirmpassword)){
        echo "Please fill all required fields";
        exit;
    }

    if ($password !== $confirmpassword) {
        echo "Password and confirm password do not match";
        exit;
    }

    // $checkStmt = $conn->prepare("SELECT id FROM user_Data WHERE email = ?");
    // $checkStmt->bind_param("s", $email);
    // $checkStmt->execute();
    // if ($checkStmt->get_result()->num_rows > 0) {
    //     echo "Email already registered. Please login.";
    //     exit;
    // }
    // $checkStmt->close();
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role="user";
    $stmt = $conn->prepare("INSERT INTO users(name, email, password ,role ) VALUES (?, ?, ?,?)");
    $stmt->execute([
        $fullname,
        $email, 
        $hashedPassword, 
        $role,
    ]);
    exit;

}else{
    echo"Invalid request";
}