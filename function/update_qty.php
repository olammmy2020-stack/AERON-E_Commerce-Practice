
<?php 
    @session_start();

    $cart_qty = $_POST['qty'];
    $product_id = $_POST['id'];
    $user_id = $_SESSION['user_id'];

    include('database.php');

    $update_qty = array_combine($product_id, $cart_qty);

    foreach ($update_qty as $id => $qty) {


        $stmt = $conn->prepare("
            UPDATE cart_tb 
            SET cart_qty = ? 
            WHERE product_id = ? AND user_id = ?
        ");

        $stmt->bind_param("iii", $qty, $id, $user_id);
        $stmt->execute();
    }

    $_SESSION['update'] = "";

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
?>
