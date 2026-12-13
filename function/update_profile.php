<?php 
    @session_start();
    $user_id = $_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $address = $_POST['address'];
    $user_img = $_FILES['img'];
    
    include('database.php');

    $sql = "SELECT * FROM user_tb WHERE user_id ='$user_id'";
    $query = $conn->query($sql);
    $user = $query->fetch_assoc();

    $img = $user['user_img'];

    if ($user_img['error'] === UPLOAD_ERR_OK){
        $type = mime_content_type($user_img['tmp_name']);
        $ext = [
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp'
        ];

    if(isset($ext[$type]) && $user_img['size'] <= 10 * 1024 * 1024){
        $new_img = bin2hex(random_bytes(8)).".".$ext[$type];
        if(move_uploaded_file($user_img['tmp_name'], 'upload/'. $new_img)){
                    $img = $new_img;
                }
            }
        }

        $stmt = $conn->prepare("UPDATE user_tb SET user_firstname = ?, user_lastname = ?, user_address = ?, user_img = ? WHERE user_id = ?");
        $stmt -> bind_param("ssssi", $firstname, $lastname, $address, $img, $user_id);
        if($stmt -> execute()){
            $_SESSION['success'] = "";
            
            header('location: '. $_SERVER['HTTP_REFERER']);
            exit;
        }
?>

