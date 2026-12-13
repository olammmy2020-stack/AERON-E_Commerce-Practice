<?php 
    @session_start();
    $id  = $_REQUEST['id'];

    include('database.php');
    require_once('config.php');
    $stmt = $conn->prepare("DELETE FROM product_tb WHERE product_id = ?");
    $stmt -> bind_param("i", $id);
    if($stmt -> execute()){
            $_SESSION['delete'] = "";
    }

    header("location: ../product.php#product");
    exit;
?>