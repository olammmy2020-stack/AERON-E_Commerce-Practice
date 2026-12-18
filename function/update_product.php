<?php 
    @session_start();
    
    $name = $_POST['name'];
    $product_img = $_FILES['product_img'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $des = $_POST['des'];
    $cate = $_POST['cate'];
    $product_id = $_POST['id'];

    include('database.php');

    $sql = "SELECT * FROM product_tb WHERE product_id = '$product_id'";
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();

    $img = $row['product_img'];

    if($product_img['error'] === UPLOAD_ERR_OK){
        $type = mime_content_type($product_img['tmp_name']);
        $ext = [
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            'image/png' => 'png'
        ];

        if(isset($ext[$type]) && $product_img['size'] <= 10 * 1024 * 1024){
            $new_img = bin2hex(random_bytes(8)).".".$ext[$type];
            if(move_uploaded_file($product_img['tmp_name'], 'upload/'. $new_img)){
                $img = $new_img;
            }
        }
    }

    $stmt = $conn->prepare("UPDATE product_tb SET product_name = ?,
    product_qty = ?,
    product_price = ?,
    product_des = ?,
    cate_id = ?,
    product_img = ?
    WHERE product_id = ?");
    $stmt -> bind_param("sidsisi", $name, $qty, $price, $des, $cate, $img, $product_id);
    if($stmt -> execute()){
        $_SESSION['successed'] = "";

        header('location: ../admin/inventory.php');
        exit;
    }else{
        $_SESSION['errored'] = "";

        header('location: ../admin/inventory.php');
        exit;
    }
?>