<?php

session_start();

include('../restaurant/config/db.php');

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'] ?? '';

    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("

        SELECT *
        FROM users
        WHERE email = ?

    ");

    $stmt->execute([
        $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    /* EMAIL NOT FOUND */

    if(!$user){

        echo "email_error";
        exit;
    }

    /* WRONG PASSWORD */

    if(!password_verify($password, $user['password'])){

        echo "password_error";
        exit;
    }

    /* LOGIN SUCCESS */

    $_SESSION['user_id'] = $user['id'];

    $_SESSION['user_name'] = $user['name'];

    $_SESSION['role'] = $user['role'];

    if($user['role'] == 'admin'){

        echo "admin";

    } else if($user['role'] == 'restaurant'){

        echo "restaurant";

    } else {

        echo "user";
    }

    exit;
}
?>