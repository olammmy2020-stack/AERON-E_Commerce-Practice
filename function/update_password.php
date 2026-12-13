<?php 
    @session_start();
    $password = $_POST['password'];
    $user_id = $_REQUEST['id'];
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    include('database.php');

    $stmt = $conn->prepare("UPDATE user_tb SET user_password = ? WHERE user_id = ?");
    $stmt -> bind_param("si", $password_hash, $user_id);
    if($stmt -> execute()){
        $_SESSION['update'] = "";

        header('location: ../login.php');
        exit;
    }
?>