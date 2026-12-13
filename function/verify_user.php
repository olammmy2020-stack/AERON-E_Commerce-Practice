<?php
    @session_start();
    
    $username = $_POST['username'];
    $dob = $_POST['dob'];

    include('database.php');

    $stmt = $conn->prepare("SELECT * FROM user_tb WHERE user_name = ? AND user_dob = ?");
    $stmt -> bind_param("ss", $username, $dob);
    $stmt -> execute();

    $result = $stmt -> get_result();
    if($result->num_rows>0){
        $row = $result -> fetch_assoc();

        header("Location: ../change_password.php?id=".$row['user_id']."");
        exit;
    }else{
        $_SESSION['notmatch'] = "";
        
        header('location:'. $_SERVER['HTTP_REFERER']);
        exit;
    }
?>